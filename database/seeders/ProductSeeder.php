<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::upsert([
            ['name'=>'ChipsBrow','slug'=>'chipsbrow-kecil','variant'=>'Kecil','weight'=>'30gr','price'=>5000,'stock'=>50,'image'=>'images/chipsbrow.png','description'=>'Brownies premium dengan chocolate chip berkualitas tinggi. Tekstur fudgy sempurna dalam kemasan praktis.'],
            ['name'=>'ChipsBrow','slug'=>'chipsbrow-besar','variant'=>'Besar','weight'=>'110gr','price'=>21000,'stock'=>30,'image'=>'images/chipsbrow.png','description'=>'Brownies premium dengan chocolate chip berkualitas tinggi. Ukuran besar untuk dinikmati bersama keluarga.'],
            ['name'=>'Brown Sugar Mini Cookies','slug'=>'brown-sugar-cookies','variant'=>null,'weight'=>'80gr','price'=>10000,'stock'=>40,'image'=>'images/cookies.png','description'=>'Mini cookies dengan brown sugar yang renyah di luar, chewy di dalam. Perfect snack untuk menemani harimu.'],
        ], ['slug'], ['name','variant','weight','price','stock','image','description']);
    }
}
