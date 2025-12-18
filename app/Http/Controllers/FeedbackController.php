<?php

// app/Http/Controllers/FeedbackController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function showForm()
    {
        return view('feedback');
    }

  public function submitForm(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email',
        'phone'   => 'required|digits:10',
        'message' => 'required|string',
    ]);

     Feedback::create($request->all());

    return back()->with('success', 'आपका फीडबैक सफलतापूर्वक सेव हो गया है!');
}
public function index()
{
    $feedbacks = Feedback::latest()->paginate(10); // Paginated
    return view('admin.feedback.index', compact('feedbacks'));
}

}

