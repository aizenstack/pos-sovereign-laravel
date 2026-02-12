<?php

namespace App\Http\Controllers;

use App\Models\CustomerModel;
use Illuminate\Http\Request;

class CustomerController extends Controller
{

    public function index()
    {
        $customers = CustomerModel::all();

        return view('customer.index', compact('customers'));
    }
    public function create()
    {
        return view('customer.create');
    }


    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|max:255',
            'address' => 'nullable',
            'phone' => 'nullable'
        ]);

        CustomerModel::create($validate);

        return redirect()->route('customer.index')->with('success', 'Successfuly Create Customer');
    }


    public function show(CustomerModel $customer)
    {
        return view('customer.show', compact('customer'));
    }


    public function edit(CustomerModel $customer)
    {
        return view('customer.edit', compact('customer'));
    }


    public function update(Request $request, CustomerModel $customer)
    {
        $validate = $request->validate([
            'name' => 'required|max:255',
            'address' => 'nullable',
            'phone' => 'nullable'
        ]);

        $customer->update($validate);

        return redirect()->route('customer.index')->with('success', 'Customer Successfuly to Update');
    }


    public function destroy(CustomerModel $customer)
    {
        $customer->delete();

        return redirect()->route('customer.index')->with('success', 'Customer Successfuly to Delete');
    }
}
