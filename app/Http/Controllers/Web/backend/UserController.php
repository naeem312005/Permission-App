<?php

namespace App\Http\Controllers\Web\backend;


use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    //
    public function index()
    {


        return view('dashboard');
    }
    public function userIndex(Request $request)
    {

        if ($request->ajax()) {

            $data = User::select('*');
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                 $btn = ' <form action="' . route('users.destroy', $row->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit"  class="btn btn-danger btn-sm delete-btn">Delete</button>
                          </form>';
                return $btn;
                })

                ->rawColumns(['action'])

                ->make(true);
        }

        return view('backend.layouts.user.userIndex');
    }
    public function destroy($id){
        $user = User::find($id);
        $user->delete();
        return redirect()->back()->with('success','User Deleted Successfully');

    }
}
