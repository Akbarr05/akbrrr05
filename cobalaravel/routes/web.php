use App\Http\Controllers\HomepageController;
use App\Http\Controllers\ItemController;

Route::get('/', [HomepageController::class, 'index']);
Route::resource('items', ItemController::class);
