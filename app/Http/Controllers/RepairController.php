<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function index()
    {
        $repairs = Repair::with(['customer', 'technician'])
                        ->latest()
                        ->get();
        
        $statusCounts = [
            'pending' => Repair::where('status', 'pending')->count(),
            'repairing' => Repair::where('status', 'repairing')->count(),
            'ready' => Repair::where('status', 'ready')->count(),
            'total' => Repair::count()
        ];

        return view('repairs.index', compact('repairs', 'statusCounts'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('status', true)->get();
        $technicians = User::where('role_id', 2)->where('status', true)->get(); // Personel kullanıcılar
        $trackingNumber = Repair::generateTrackingNumber();

        return view('repairs.create', compact('customers', 'products', 'technicians', 'trackingNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'device_name' => 'required|string|max:255',
            'device_model' => 'required|string|max:255',
            'imei' => 'nullable|string|max:255',
            'problem_description' => 'required|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'priority' => 'required|in:1,2,3',
            'received_date' => 'required|date',
            'estimated_delivery_date' => 'nullable|date|after:received_date',
            'technician_id' => 'nullable|exists:users,id',
        ]);

        $repairData = $request->all();
        $repairData['tracking_number'] = Repair::generateTrackingNumber();

        Repair::create($repairData);

        return redirect()->route('repairs.index')
            ->with('success', 'Bakım kaydı başarıyla oluşturuldu. Takip No: ' . $repairData['tracking_number']);
    }

    public function show(Repair $repair)
    {
        $repair->load(['customer', 'technician', 'product']);
        return view('repairs.show', compact('repair'));
    }

    public function edit(Repair $repair)
    {
        $customers = Customer::all();
        $products = Product::where('status', true)->get();
        $technicians = User::where('role_id', 2)->where('status', true)->get();
        $statuses = Repair::getStatusOptions();
        $priorities = Repair::getPriorityOptions();

        return view('repairs.edit', compact('repair', 'customers', 'products', 'technicians', 'statuses', 'priorities'));
    }

    public function update(Request $request, Repair $repair)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'device_name' => 'required|string|max:255',
            'device_model' => 'required|string|max:255',
            'imei' => 'nullable|string|max:255',
            'problem_description' => 'required|string',
            'diagnosis' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'final_cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,diagnosed,repairing,waiting_parts,ready,completed,delivered',
            'priority' => 'required|in:1,2,3',
            'received_date' => 'required|date',
            'estimated_delivery_date' => 'nullable|date|after:received_date',
            'completed_date' => 'nullable|date|after:received_date',
            'delivered_date' => 'nullable|date|after:received_date',
            'technician_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        $repair->update($request->all());

        return redirect()->route('repairs.index')
            ->with('success', 'Bakım kaydı başarıyla güncellendi.');
    }

    public function updateStatus(Request $request, Repair $repair)
    {
        $request->validate([
            'status' => 'required|in:pending,diagnosed,repairing,waiting_parts,ready,completed,delivered',
            'diagnosis' => 'nullable|string',
            'final_cost' => 'nullable|numeric|min:0',
        ]);

        $updateData = ['status' => $request->status];

        if ($request->filled('diagnosis')) {
            $updateData['diagnosis'] = $request->diagnosis;
        }

        if ($request->filled('final_cost')) {
            $updateData['final_cost'] = $request->final_cost;
        }

        // Tamamlandı veya teslim edildi durumlarında tarih güncelle
        if ($request->status == 'completed') {
            $updateData['completed_date'] = now();
        } elseif ($request->status == 'delivered') {
            $updateData['delivered_date'] = now();
        }

        $repair->update($updateData);

        return redirect()->back()
            ->with('success', 'Durum başarıyla güncellendi.');
    }

    public function destroy(Repair $repair)
    {
        $repair->delete();
        return redirect()->route('repairs.index')
            ->with('success', 'Bakım kaydı başarıyla silindi.');
    }

    public function search()
    {
        return view('repairs.search');
    }

    public function track(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required|string'
        ]);

        $repair = Repair::with(['customer', 'technician'])
                        ->where('tracking_number', $request->tracking_number)
                        ->first();

        if (!$repair) {
            return redirect()->route('repairs.search')
                ->with('error', 'Bu takip numarasına ait kayıt bulunamadı.');
        }

        return view('repairs.track', compact('repair'));
    }
}