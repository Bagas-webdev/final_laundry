<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Customer;
use Barryvdh\DomPDF\Facade\Pdf;


class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $transactions = Transaction::query()
        ->when($request->search, function ($query, $search) {
            $query->whereHas('customer', function($q) use ($search) {
                $q->where('namcu', 'like', "%{$search}%");
            });
        })
        ->paginate(10);
    return view('transaction.index', compact('transactions'));
}

    /**
     *
     * Show the form for creating a new resource.
     */
    public function create()
{
    $customers = Customer::all();
    $services = Service::all();
    return view('transaction.create', compact('customers', 'services'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $data = $request->validate([
        'customer_id'=> 'required|exists:customers,id',
        'service_id'=> 'required|exists:services,id',
        'weight'=> 'required|numeric',
        'status'=> 'required',
    ]);

    // Hitung total harga
    $data['total_price'] = Transaction::total_price($request->service_id, $request->customer_id, $request->weight);

    Transaction::create($data);

    return redirect()->route('transaction.index')->with('success', 'Data Sukses Ditambahkan.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
{
    // Mengirim data ke view agar dropdown bisa diisi
    $customers = Customer::all();
    $services = Service::all();

    return view('transaction.edit', compact('transaction', 'customers', 'services'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
{
    $data = $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'service_id'   => 'required|exists:services,id',
        'weight'        => 'required|numeric',
        'status'       => 'required|in:Waiting for Payment,Processing,Processed,Returned',
    ]);

    // Hitung ulang total harga berdasarkan input baru
    $data['total_price'] = Transaction::total_price(
        $request->service_id,
        $request->customer_id,
        $request->weight
    );

    $transaction->update($data);

    return redirect()->route('transaction.index')->with('success', 'Data berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transaction.index')->with('success', 'Data Sukses Dihapus.');
    }

    public function report()
{
    // 1. ambil data + relasi
    $transactions = Transaction::with(['customer', 'service'])->get();

    // 2. hitung total
    $grandTotal = $transactions->sum('total_price');

    // 3. load view ke PDF
    $pdf = Pdf::loadView('transaction.report', compact('transactions', 'grandTotal'));

    // 4. tampilkan PDF (PERBAIKAN DI SINI)
    // Gunakan stream() untuk melihat di browser, atau download() untuk langsung unduh
    return $pdf->stream('report-transaction.pdf');
}

public function struk(Transaction $transaction)
{
    $pdf = Pdf::loadView('transaction.struk', compact('transaction'));

    // Ukuran kertas struk thermal 80mm
    $pdf->setPaper([0, 0, 226.77, 500], 'portrait');

    // Nama file download disesuaikan
    return $pdf->stream('Struk-Laundry-' . $transaction->id . '.pdf');
}

}
