<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with('student')
            ->when($request->filled('status'),     fn($q) => $q->where('status',     $request->status))
            ->when($request->filled('student_id'), fn($q) => $q->where('student_id', $request->student_id))
            ->latest()
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'data' => $payments->items(),
            'meta' => [
                'total'        => $payments->total(),
                'current_page' => $payments->currentPage(),
                'last_page'    => $payments->lastPage(),
            ],
            'summary' => [
                'total_paid'    => Payment::where('status', 'paid')->sum('amount'),
                'total_pending' => Payment::where('status', 'pending')->sum('amount'),
                'total_overdue' => Payment::where('status', 'overdue')->sum('amount'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'concept'    => 'required|string|max:120',
            'amount'     => 'required|numeric|min:0',
            'due_date'   => 'required|date',
            'paid_date'  => 'nullable|date',
            'status'     => 'in:paid,pending,overdue',
            'notes'      => 'nullable|string',
        ]);

        $lastNum = Payment::count() + 1;
        $data['receipt_number'] = 'REC-' . str_pad($lastNum, 5, '0', STR_PAD_LEFT);

        if ($data['status'] === 'paid' && empty($data['paid_date'])) {
            $data['paid_date'] = now()->toDateString();
        }

        $payment = Payment::create($data);
        $payment->load('student');
        return response()->json($payment, 201);
    }

    public function show(Payment $payment)
    {
        $payment->load('student');
        return response()->json($payment);
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'concept'   => 'sometimes|required|string|max:120',
            'amount'    => 'sometimes|required|numeric|min:0',
            'due_date'  => 'sometimes|required|date',
            'paid_date' => 'nullable|date',
            'status'    => 'in:paid,pending,overdue',
            'notes'     => 'nullable|string',
        ]);

        if (isset($data['status']) && $data['status'] === 'paid' && empty($payment->paid_date)) {
            $data['paid_date'] = now()->toDateString();
        }

        $payment->update($data);
        return response()->json($payment);
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(['message' => 'Pago eliminado.']);
    }
}
