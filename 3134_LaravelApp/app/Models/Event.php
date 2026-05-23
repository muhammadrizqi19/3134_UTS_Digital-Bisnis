<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Admin\EventController as EventAdminController;
use Illuminate\Routing\Router;
class Event extends Model
{
    protected $fillable = [
    'category_id', 'title', 'description', 'date',
    'location', 'price', 'stock', 'poster_path'
    ];
    public function category() {
        return $this->belongsTo(Category::class);
    }
}
Router::prefix('admin')->name('admin.')->group(function () {
Router::resource('events', EventAdminController::class);
});



