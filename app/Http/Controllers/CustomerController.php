<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('repairs')->latest()->get();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'tc_kimlik' => 'nullable|string|unique:customers,tc_kimlik',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Müşteri başarıyla oluşturuldu.');
    }

    public function show(Customer $customer)
    {
        $customer->load('repairs.technician');
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'tc_kimlik' => 'nullable|string|unique:customers,tc_kimlik,' . $customer->id,
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')
            ->with('success', 'Müşteri başarıyla güncellendi.');
    }

    public function destroy(Customer $customer)
    {
        // Müşteriye ait bakım kayıtları varsa silinemez
        if ($customer->repairs()->count() > 0) {
            return redirect()->route('customers.index')
                ->with('error', 'Bu müşteriye ait bakım kayıtları bulunduğu için silinemez.');
        }

        $customer->delete();
        return redirect()->route('customers.index')
            ->with('success', 'Müşteri başarıyla silindi.');
    }
}