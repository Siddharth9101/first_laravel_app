<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(){
        $url = url("/customer");
        $title = "Customer Registration";
        $data = compact("url", "title");
        return view("customer")->with($data);
    }

    public function store(Request $req){


        $customer = new Customer;
        $customer->name = $req["name"];
        $customer->email = $req["email"];
        $customer->gender = $req["gender"];
        $customer->address = $req["address"];
        $customer->country = $req["country"];
        $customer->state = $req["state"];
        $customer->dob = $req["dob"];
        $customer->password = md5($req["password"]);
        $customer->save();

        return redirect("/customer/view");
    }

    public function view(){
        $customers = Customer::all();
        $data = compact("customers");
        return view("customer-view")->with($data);
    }

    public function delete($id){
        $customer = Customer::find($id);
        if(!is_null($customer)){
            $customer->delete();
        }
        return redirect("customer/view");
    }

    public function edit($id){
        $customer = Customer::find($id);
        if(is_null($customer)){
            return redirect("customer/view");
        }else{
            $url = url("/customer/update")."/".$id;
            $title = "Update Customer";
            $data = compact("customer", "url", "title");
            return view("customer")->with($data);
        }
    }

    public function update($id, Request $req){
        $customer = Customer::find($id);
        if(is_null($customer)){
            return redirect("customer/view");
        }else{
            $customer->name = $req["name"];
            $customer->email = $req["email"];
            $customer->gender = $req["gender"];
            $customer->address = $req["address"];
            $customer->country = $req["country"];
            $customer->state = $req["state"];
            $customer->dob = $req["dob"];
            $customer->save();

            return redirect("/customer/view");
        }
    }
}
