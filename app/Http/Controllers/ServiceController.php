<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $services = Service::query()
            ->when($request->search, function ($query, $search) {
                $query->where('namser', 'like', "%{$search}%")
                      ->orWhere('price', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('service.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'namser'       => 'required|string|max:255',
            'price'        => 'required|string|max:200',
            'unit'         => 'required|string|max:100',
        ]);

        // Simpan data langsung (tanpa perlu definisikan satu-satu)
        Service::create($data);

        return redirect()->route('service.index')->with('success', 'Data Service berhasil ditambahkan.');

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
    public function edit(Service $service)
    {
        return view('service.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        // Validasi data
        $data = $request->validate([
            'namser'      => 'required|string|max:255',
            'price'    => 'required|string|max:200',
            'unit'   => 'required|string|max:100',
        ]);

        // Update data langsung
        $service->update($data);

        return redirect()->route('service.index')->with('success', 'Data Service berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('service.index')->with('success', 'Data Service berhasil dihapus.');
    }
}
