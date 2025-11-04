<?php

namespace App\Http\Controllers;
use App\Models\Boy;
use Illuminate\Http\Request;

class BoyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $boys = Boy::simplepaginate(4);
        return view('welcome',compact('boys'));
        // index is to read/select data --naveed
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('addUser');
        //create is used to open the form, opening add new user btn in homepage and form
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    { 
       
        $validated = $request->validate([
            'username' => 'required|alpha',
            'useremail' => 'required|email',
            'userage' => 'required|numeric',
            'usercity' => 'required|alpha',
           ],[
            "username.required" => "Last time tu bach gya tha, ab ki baar tw ni chory gi tujy",
            "useremail.required" => "teri pithii pe soty mary gi ab, na likh teri marzi",
            "userage.required" => "btaya tha na age k maamly careful rehna h, 30 yrs hai tw btaen 40 yr h",
            "usercity.required" => "haan muzaffarbad ka paani pasand h usy"
           ]);
           $expValue = false;     

           if(expArr.count > 0 ){
             $expValue = true;     

           }
           // on clicking add save btn in adduser form , data will be stored in database
        Boy::upsert([
            'name' => $request->username,
            'email' => $request->useremail,
            'age' => $request->userage,
            'city' => $request->usercity,     
        ],[
            'email'
        ],[
            "city"
        ]);
        return redirect()->route('boys.index') ;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $boys = Boy::find($id);
        return view('viewuser',compact('boys'));
        // it is for the singleuser data
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $boys = Boy::find($id);
        return view('updateUser',compact('boys'));
        //to show the detail of user to be updated while opening form
        // by using find method , previous detail of the user will already be shown on the form to be updated
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // method : 1
       // $boys= Boy::find($id);
        //$boys->name = $request->username;
       // $boys->email = $request->useremail;
       // $boys->age = $request->userage;
       // $boys->city = $request->usercity;

       // $boys->save();

       // method:2 Mass updat

       
       $boys = Boy::where('id',$id)
                    ->update([
                        'name' => $request->username,
                        'email' => $request->useremail,
                        'age' => $request->userage,
                         'city' => $request->usercity
                    ]);

        return redirect()->route('boys.index') ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $boys = Boy::find($id);
        $boys->delete();

        return redirect()->route('boys.index');
    }
}
