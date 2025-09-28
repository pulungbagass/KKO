<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Helpers\Flasher;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Support\Facades\Storage;

class AddEvent extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('admin.addEvent.index', [
            'judul' => 'Add Event',
            'user' => $user,
        ]);
    }

    public function detail($id)
    {
        $user = Auth::user();
        $event = Event::findOrFail($id);

        return view('admin.addEvent.detail.index', [
            'judul' => 'Detail Event',
            'event' => $event,
            'user' => $user,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul'             => 'required|string|max:255',
            'tagline'           => 'nullable|string|max:255',
            'jenis_acara'       => 'required|string|max:255',
            'waktu_mulai'       => 'required',
            'waktu_selesai'     => 'nullable',
            'tanggal_mulai'     => 'required|date',
            'tanggal_selesai'   => 'nullable|date',
            'lokasi'            => 'required|string|max:255',
            'deskripsi'         => 'required|string',
            'aktivitas_lomba'   => 'nullable|string',
            'benefit'           => 'nullable|string',
            'link_juknis'       => 'nullable|url',
            'link_pendaftaran'  => 'required|url',
            'gambar'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $event = Event::findOrFail($id);

        // Convert string to array safely
        $validated['aktivitas_lomba'] = $validated['aktivitas_lomba']
            ? array_filter(array_map('trim', explode(',', $validated['aktivitas_lomba'])))
            : [];

        $validated['benefit'] = $validated['benefit']
            ? array_filter(array_map('trim', explode(',', $validated['benefit'])))
            : [];

        // Handle gambar baru jika ada
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            $disk = Storage::disk('public');
            $baseName = 'gambarEvent_' . $event->id;
            $folder = 'event-images';

            // Hapus semua kemungkinan ekstensi lama
            foreach (['jpg', 'jpeg', 'png'] as $ext) {
                $oldPath = "{$folder}/{$baseName}.{$ext}";
                if ($disk->exists($oldPath)) {
                    $disk->delete($oldPath);
                }
            }

            // Simpan gambar baru
            $newExt = $request->file('gambar')->getClientOriginalExtension();
            $newFilename = "{$baseName}.{$newExt}";
            $newPath = $request->file('gambar')->storeAs($folder, $newFilename, 'public');

            $validated['gambar'] = $newPath;
        }

        $event->update($validated);

        Flasher::set('Berhasil Memperbarui Event', 'Perubahan telah disimpan.', 'success');
        return redirect()->route('events.detail', $event->id);
    }


    public function viewEvent(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();

        $events = Event::where(function ($query) use ($today) {
            $query->where(function ($q) use ($today) {
                // Event 1 hari saja (tanggal_selesai null)
                $q->whereDate('tanggal_mulai', $today)
                    ->whereNull('tanggal_selesai');
            })->orWhere(function ($q) use ($today) {
                // Event dengan tanggal selesai
                $q->whereDate('tanggal_mulai', '<=', $today)
                    ->whereDate('tanggal_selesai', '>=', $today);
            });
        })
            ->orderBy('tanggal_mulai')
            ->take(3)
            ->get();

        $limit = $request->get('limit', 25);
        $search = $request->get('search');
        $tanggal = $request->get('tanggal');

        $query = Event::query();

        if ($search) {
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($tanggal) {
            $query->whereDate('tanggal_mulai', $tanggal)
                ->orWhereDate('tanggal_selesai', $tanggal);
        }

        $events = $query->latest()->paginate($limit);
        return view('admin.addEvent.dataevent', compact('events', 'limit', 'search', 'tanggal'), [
            'judul' => 'Data Mahasiswa',
            'user' => $user,
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'jenis_acara' => 'required|string|max:255',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'nullable',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'aktivitas_lomba' => 'nullable|array',
            'benefit' => 'nullable|array',
            'link_juknis' => 'nullable|url',
            'link_pendaftaran' => 'required|url',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Step 1: Simpan event tanpa gambar
        $event = Event::create($validated);

        // Step 2: Upload gambar dengan nama berdasarkan ID
        if ($request->hasFile('gambar')) {
            $extension = $request->file('gambar')->getClientOriginalExtension();
            $filename = 'gambarEvent_' . $event->id . '.' . $extension;
            $path = $request->file('gambar')->storeAs('event-images', $filename, 'public');

            // Step 3: Update kolom gambar
            $event->update(['gambar' => $path]);
        }

        Flasher::set('Berhasil Menambahkan Event', "Data telah ditambah.", 'success');
        return redirect()->route('data.event');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        // Hapus gambar jika ada
        if ($event->gambar) {
            Storage::delete('public/' . $event->gambar);
        }

        $event->delete();

        Flasher::set('Berhasil Menghapus Event', "Data telah dihapus. ", 'warning');
        return redirect()->back();
    }


    // ==================================================================================  event all

    public function berlangsung()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $events = Event::where(function ($query) use ($today) {
            $query->where(function ($q) use ($today) {
                // Event 1 hari (tanpa tanggal selesai)
                $q->whereDate('tanggal_mulai', $today)
                    ->whereNull('tanggal_selesai');
            })->orWhere(function ($q) use ($today) {
                // Event multi hari
                $q->whereDate('tanggal_mulai', '<=', $today)
                    ->whereDate('tanggal_selesai', '>=', $today);
            });
        })
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('public.acara.semuaAcara.sekarang', compact('events', 'today'), [
            'judul' => 'Event Sedang Berlangsung',
            'user' => $user,
        ]);
    }

    public function akanDatang()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $events = Event::whereDate('tanggal_mulai', '>', $today)
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('public.acara.semuaAcara.akanDatang', compact('events', 'today'), [
            'judul' => 'Event Akan Datang',
            'user' => $user,
        ]);
    }

    public function sudahSelesai()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $events = Event::where(function ($query) use ($today) {
            $query->where(function ($q) use ($today) {
                // Event multi hari yang sudah selesai
                $q->whereNotNull('tanggal_selesai')
                    ->whereDate('tanggal_selesai', '<', $today);
            })->orWhere(function ($q) use ($today) {
                // Event 1 hari yang sudah lewat
                $q->whereNull('tanggal_selesai')
                    ->whereDate('tanggal_mulai', '<', $today);
            });
        })
            ->orderBy('tanggal_mulai', 'desc')
            ->get();

        return view('public.acara.semuaAcara.sudahSelesai', compact('events', 'today'), [
            'judul' => 'Event Sudah Selesai',
            'user' => $user,
        ]);
    }
}
