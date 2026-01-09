<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interest;
use Illuminate\Http\Request;

class InterestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $interests = Interest::latest()->paginate(10);
        return view('admin.interests.index', compact('interests'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Interest::findOrFail($id)->delete();
        return redirect()->route('admin.interests.index')->with('success', 'Interest entry deleted successfully.');
    }
}
