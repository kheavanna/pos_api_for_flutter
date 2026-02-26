<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\CustomerService;
use App\Http\Requests\StoreCustomerRequest;

class CustomerController extends Controller
{
    private $customerService;
    public function __construct(
        CustomerService $customerService,
    ) {
        $this->customerService = $customerService;
    }
    public function index(StoreCustomerRequest $request)
    {
        $customers = $this->customerService->getAllCustomer();
        return view('customer.index', compact('customers'));
    }
    public function create()
    {
        return view('customer.create');
    }
    public function store(StoreCustomerRequest $request)
    {
        $this->customerService->storeCustomer($request->validated());
        return redirect()->route('customer.index')->with('success', 'ប្រភេទផលិតផលត្រូវបានបង្កើត!');
    }
    public function show(Customer $customer)
    {
        return view('customer.show', compact('customer'));
    }
    public function edit($id)
    {
        $this->customerService->getCustomerById($id);
        return view('customer.edit', compact('customer'));
    }
    public function update(StoreCustomerRequest $request, $id)
    {
        $this->customerService->updateCustomer($id, $request->validated());
        return redirect()->route('customer.index')->with('success', 'អតិថិជនបានកែបសម្រេចដោយជោគជ័យ !.');
    }
    public function destroy($id)
    {
        $this->customerService->deleteCustomer($id);
        return redirect()->route('customer.index')->with('success', 'អតិថិជនបានលុបដោយជោគជ័យ !.');
    }
}
