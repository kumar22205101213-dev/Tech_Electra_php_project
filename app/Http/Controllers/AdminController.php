<?php

namespace App\Http\Controllers;                    
                                                   

use App\Models\Registration;
use App\Models\Order;
use Illuminate\Http\Request;                        

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

   
    public function getRegisterData(Request $request)
    {
        $query = Registration::select('id','name','username','email','phone','created_at')
                             ->orderBy('id','desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name','like',"%$search%")
                  ->orWhere('username','like',"%$search%")
                  ->orWhere('email','like',"%$search%")
                  ->orWhere('phone','like',"%$search%");
            });
        }

        $users = $query->paginate(15);
        return response()->json($users);
    }

    public function getOrderData(Request $request)
    {
        $query = Order::select('id','first_name','last_name','phone','email','district','payment_method','delivery_method','delivery_charge','created_at')
                      ->orderBy('id','desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name','like',"%$search%")
                  ->orWhere('last_name','like',"%$search%")
                  ->orWhere('phone','like',"%$search%")
                  ->orWhere('district','like',"%$search%");
            });
        }

        $orders = $query->paginate(15);
        return response()->json($orders);
    }

    public function deleteRegister($id)
    {
        Registration::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function deleteOrder($id)
    {
        Order::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }



public function storeRegister(Request $request)
{
    $request->validate([
        'name' => 'required',
        'username' => 'required|unique:registrations',
        'email' => 'required|email|unique:registrations',
        'phone' => 'required',
        'password' => 'required|min:4'
    ]);

    Registration::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => ($request->password),
    ]);

    return response()->json(['success' => true]);
}



public function updateRegister(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'username' => 'required|unique:registrations,username,'.$id,
        'email' => 'required|email|unique:registrations,email,'.$id,
        'phone' => 'required',
        'password' => 'nullable|min:4'
    ]);

    $user = Registration::findOrFail($id);

    $data = $request->only(['name', 'username', 'email', 'phone']);

    
    if ($request->password) {
        $data['password'] = ($request->password);
    }

    $user->update($data);

    return response()->json(['success' => true]);
}

}






