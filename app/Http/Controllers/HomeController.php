<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Notification;
use App\Models\News;

class HomeController extends Controller
{
   public function index()
{
    $news = News::where('is_active', true)->latest()->take(5)->get();
    $event = Event::getActiveEvent();
    return view('home', compact('news', 'event'));
}
}
