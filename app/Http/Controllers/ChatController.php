<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Chat;
use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        $percakapan = PengajuanTukarTambah::query()
            ->with([
                'pengguna',
                'barangDitawarkan',
                'barangDiminta.pengguna',
                'chat.pesanChat' => fn ($query) => $query
                    ->with('pengguna')
                    ->orderByDesc('waktu_kirim')
                    ->orderByDesc('id_pesan')
                    ->limit(1),
            ])
            ->where(function ($query) use ($pengguna): void {
                $query->where('id_pengguna', $pengguna->id_pengguna)
                    ->orWhereHas(
                        'barangDiminta',
                        fn ($barangQuery) => $barangQuery->where('id_pengguna', $pengguna->id_pengguna)
                    );
            })
            ->orderByDesc('id_pengajuan')
            ->get();

        $directChats = Chat::query()
            ->with(['barang', 'penggunaPemulai', 'pesanChat' => fn ($query) => $query
                ->with('pengguna')
                ->orderByDesc('waktu_kirim')
                ->orderByDesc('id_pesan')
                ->limit(1)])
            ->whereNull('id_pengajuan')
            ->where(function ($query) use ($pengguna): void {
                $query->where('id_pengguna_pemulai', $pengguna->id_pengguna)
                    ->orWhereHas(
                        'barang',
                        fn ($barangQuery) => $barangQuery->where('id_pengguna', $pengguna->id_pengguna)
                    );
            })
            ->orderByDesc('id_chat')
            ->get();

        return view('chat-list', compact('pengguna', 'percakapan', 'directChats'));
    }

    public function startForBarang(Request $request, Barang $barang): RedirectResponse
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);
        abort_unless($barang->status_barang === 'Tersedia', 404);
        abort_if((int) $barang->id_pengguna === (int) $pengguna->id_pengguna, 403);

        $chat = Chat::query()->firstOrCreate(
            [
                'id_barang' => $barang->id_barang,
                'id_pengguna_pemulai' => $pengguna->id_pengguna,
            ],
            ['id_pengajuan' => null]
        );

        return redirect()->route('chat.show', $chat);
    }

    public function showDirect(Request $request, Chat $chat): View
    {
        $pengguna = $this->authorizeDirectParticipant($request, $chat);
        $chat->load([
            'barang.pengguna',
            'penggunaPemulai',
            'pesanChat' => fn ($query) => $query
                ->with('pengguna')
                ->orderBy('waktu_kirim')
                ->orderBy('id_pesan'),
        ]);
        $directBarang = $chat->barang;
        abort_unless($directBarang instanceof Barang, 404);

        $lawanChat = (int) $chat->id_pengguna_pemulai === (int) $pengguna->id_pengguna
            ? $directBarang->pengguna
            : $chat->penggunaPemulai;
        $pengajuan = null;
        $pesan = $chat->pesanChat;
        $isDirectChat = true;

        return view('chat', compact(
            'chat',
            'directBarang',
            'isDirectChat',
            'lawanChat',
            'pengajuan',
            'pengguna',
            'pesan',
        ));
    }

    public function storeDirect(Request $request, Chat $chat): RedirectResponse
    {
        $pengguna = $this->authorizeDirectParticipant($request, $chat);
        $validated = $request->validate([
            'isi_pesan' => ['required', 'string', 'max:2000'],
        ]);

        $chat->pesanChat()->create([
            'id_pengguna' => $pengguna->id_pengguna,
            'isi_pesan' => $validated['isi_pesan'],
        ]);

        return redirect()
            ->route('chat.show', $chat)
            ->with('success', 'Pesan berhasil dikirim.');
    }

    public function show(Request $request, PengajuanTukarTambah $pengajuan): View
    {
        $pengguna = $this->authorizeParticipant($request, $pengajuan);

        $pengajuan->load(['pengguna', 'barangDitawarkan', 'barangDiminta.pengguna']);

        $chat = $pengajuan->chat()
            ->with([
                'pesanChat' => fn ($query) => $query
                    ->with('pengguna')
                    ->orderBy('waktu_kirim')
                    ->orderBy('id_pesan'),
            ])
            ->first();

        $lawanChat = (int) $pengajuan->id_pengguna === (int) $pengguna->id_pengguna
            ? $pengajuan->barangDiminta?->pengguna
            : $pengajuan->pengguna;
        $pesan = $chat?->pesanChat ?? collect();
        $directBarang = null;
        $isDirectChat = false;

        return view('chat', compact(
            'chat',
            'directBarang',
            'isDirectChat',
            'lawanChat',
            'pengajuan',
            'pengguna',
            'pesan',
        ));
    }

    public function store(Request $request, PengajuanTukarTambah $pengajuan): RedirectResponse
    {
        $pengguna = $this->authorizeParticipant($request, $pengajuan);
        $validated = $request->validate([
            'isi_pesan' => ['required', 'string', 'max:2000'],
        ]);

        $chat = $pengajuan->chat()->firstOrCreate([]);
        $chat->pesanChat()->create([
            'id_pengguna' => $pengguna->id_pengguna,
            'isi_pesan' => $validated['isi_pesan'],
        ]);

        return redirect()
            ->route('pengajuan.chat.show', $pengajuan)
            ->with('success', 'Pesan berhasil dikirim.');
    }

    private function authorizeParticipant(Request $request, PengajuanTukarTambah $pengajuan): Pengguna
    {
        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);

        $pengajuan->loadMissing('barangDiminta');

        $isPengaju = (int) $pengajuan->id_pengguna === (int) $pengguna->id_pengguna;
        $isPemilikBarangDiminta = (int) ($pengajuan->barangDiminta?->id_pengguna ?? 0)
            === (int) $pengguna->id_pengguna;

        abort_unless($isPengaju || $isPemilikBarangDiminta, 404);

        return $pengguna;
    }

    private function authorizeDirectParticipant(Request $request, Chat $chat): Pengguna
    {
        abort_unless($chat->id_pengajuan === null && $chat->id_barang !== null, 404);

        $pengguna = $request->user();
        abort_unless($pengguna instanceof Pengguna, 403);
        $chat->loadMissing('barang');

        $isPemulai = (int) $chat->id_pengguna_pemulai === (int) $pengguna->id_pengguna;
        $isPemilikBarang = (int) ($chat->barang?->id_pengguna ?? 0)
            === (int) $pengguna->id_pengguna;

        abort_unless($isPemulai || $isPemilikBarang, 404);

        return $pengguna;
    }
}
