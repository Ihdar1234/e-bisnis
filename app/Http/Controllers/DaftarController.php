<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Retribution;     // Menggunakan Model Baru
use App\Models\RetributionItem; // Menggunakan Model Baru

use Illuminate\Support\Facades\DB;
class DaftarController extends Controller
{
    public function index()
    {
        return view('parkir.coba');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            // Validasi unik ke tabel 'retributions'
            'invoice_code' => 'required|string|unique:retributions,invoice_code',
            'payment_method' => 'required|string',
            'items' => 'required|json',
        ]);

        try {
            DB::beginTransaction();

            $filePath = null;
            if ($request->hasFile('bukti_transfer')) {
                $filePath = $request->file('bukti_transfer')->store('uploads/bukti', 'public');
            }

            // Simpan ke tabel Retribution
            $retribution = Retribution::create([
                'invoice_code' => $request->invoice_code,
                'payer_name' => $request->nama,
                'payer_id_number' => $request->nik,
                'payer_address' => $request->alamat,
                'total_amount' => 0, 
                'payment_method' => $request->payment_method,
                'status' => 'paid',
                'proof_file' => $filePath,
            ]);

            $items = json_decode($request->items, true);
            $grandTotal = 0;

            foreach ($items as $item) {
                $subtotal = $item['harga'] * $item['volume'];
                $grandTotal += $subtotal;

                // Simpan ke tabel RetributionItem
                RetributionItem::create([
                    'retribution_id' => $retribution->id,
                    'service_name' => $item['nama'],
                    'volume' => $item['volume'],
                    'price' => $item['harga'],
                    'subtotal' => $subtotal,
                ]);
            }

            $retribution->update(['total_amount' => $grandTotal]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Retribusi berhasil disimpan',
                'data' => $retribution
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
