<?php

namespace App\Http\Controllers;
use App\Models\Boat;
use Illuminate\Http\Request;

class BoatController extends Controller
{
    public function boatName($name){
        setcookie('name', $name, time()+3600);
        return view('hello', ['name' => $name]);
    }

    public function sendBoat(Request $req){
        $name = $req->input('name');
        $boat = new Boat();
        $boat->name = $name;
        $boat->save();
        return redirect('/hello')->with('success', 'เพิ่มแล้วเด้อ');
    }

    public function hello(){
        $boats = Boat::all();
        return view('hello', ['boats' => $boats, 'name' => '']);
    }
}
