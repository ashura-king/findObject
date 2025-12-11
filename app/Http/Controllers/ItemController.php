<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function index()
    {
        $lostItems = Item::where('type', 'lost')->where('status', 'pending')->latest()->get();
        $foundItems = Item::where('type', 'found')->where('status', 'pending')->latest()->get();
        
        return view('dashboard', compact('lostItems', 'foundItems'));
    }
 public function search(Request $request)
    {
        $query = $request->input('q');
        $type = $request->input('type');
        $category = $request->input('category');

        $items = Item::where('status', 'pending')
                    ->when($query, function($q) use ($query) {
                        return $q->where(function($subq) use ($query) {
                            $subq->where('title', 'LIKE', "%{$query}%")
                                 ->orWhere('description', 'LIKE', "%{$query}%")
                                 ->orWhere('location', 'LIKE', "%{$query}%");
                        });
                    })
                    ->when($type, function($q) use ($type) {
                        return $q->where('type', $type);
                    })
                    ->when($category, function($q) use ($category) {
                        return $q->where('category', $category);
                    })
                     ->latest()
                    ->get();

        return view('search', compact('items', 'query', 'type', 'category'));
    }

    public function show($id){
        $item = Item::findorFail($id);
        return view('items.show',compact('item'));
    }

    public function create()
    {
        return view('items.create');
    }
    public function store(Request $request)
    {
       
        if(!Auth::check()){
            return redirect()->route('login')->with('error','plese login to report an item');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:lost,found',
            'category' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'date_lost_found' => 'required|date',
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
      try{
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
        }

        Item::create([
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'category' => $request->category,
            'location' => $request->location,
            'date_lost_found' => $request->date_lost_found,
            'contact_name' => $request->contact_name,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'image' => $imagePath,
            'user_id' => Auth::id(),
            'status' => 'pending'
            
        ]);

        return redirect()->route('dashboard')->with('success', 'Item added successfully!');
    }catch(\Exception $e){
        return redirect()->back()->with('error', 'Error reporting item: ' . $e->getMessage())->withInput();
    }
}

    public function markResolved($id)
    {
        $item = Item::findOrFail($id);
        $item->update(['status' => 'resolved']);

        return redirect()->route('dashboard')->with('success', 'Item marked as resolved!');
    }

    
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('dashboard')->with('success', 'Item deleted successfully!');
    }
}