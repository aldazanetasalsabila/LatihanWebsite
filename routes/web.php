<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Halaman Beranda
Route::get('/', function () {
    return view('welcome');
})->name('beranda');

// Halaman Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses Login
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password'); 
    if ($username === 'alda' && $password === 'aldacantik16') {
        return redirect()->route('produk');
    } else {
        return back()->with('error', 'Username atau Password salah!');
    }
})->name('login.process');

// Halaman Produk Penjualan (20 PRODUK LOKAL)
Route::get('/produk', function () {
    $produk = [
        ['id' => 1, 'nama' => 'Wardah Matte Lip Cream', 'harga' => 'Rp 62.000', 'foto' => 'images/makeup_wardah_lipcream.jpg', 'deskripsi' => 'Lip cream velvet matte dengan formula ringan dan tahan lama.', 'shades' => ['03 See You Latte', '09 Mauve On', '11 Brown Creator']],
        ['id' => 2, 'nama' => 'Make Over Powerstay Foundation', 'harga' => 'Rp 175.000', 'foto' => 'images/makeup_makeover_foundation.jpg', 'deskripsi' => 'Foundation cair matte, tahan hingga 24 jam dengan coverage tinggi.', 'shades' => ['N10 Marble', 'W22 Warm Ivory', 'N30 Natural Beige']],
        ['id' => 3, 'nama' => 'Emina Creamy Tint', 'harga' => 'Rp 44.000', 'foto' => 'images/makeup_emina_tint.jpg', 'deskripsi' => 'Lip tint dengan tekstur creamy dan hasil akhir semi-matte.', 'shades' => ['01 Brick Town', '03 Cherry Soda', '05 Peach Please']],
        ['id' => 4, 'nama' => 'Somethinc Copy Paste Cushion', 'harga' => 'Rp 185.000', 'foto' => 'images/makeup_somethinc_cushion.jpg', 'deskripsi' => 'Cushion viral dengan coverage tinggi dan hasil akhir flawless.', 'shades' => ['C01 Perle', 'W02 Serene', 'N03 Nina']],
        ['id' => 5, 'nama' => 'Luxcrime Blur & Cover Primer', 'harga' => 'Rp 110.000', 'foto' => 'images/makeup_luxcrime_primer.jpg', 'deskripsi' => 'Primer untuk menyamarkan pori-pori dan membuat makeup tahan lama.', 'shades' => ['Translucent']],
        ['id' => 6, 'nama' => 'Rose All Day Lip Gloss', 'harga' => 'Rp 145.000', 'foto' => 'images/makeup_rad_gloss.jpg', 'deskripsi' => 'Lip gloss non-lengket dengan hasil kilau sehat.', 'shades' => ['Glow', 'Pop', 'Chill']],
        ['id' => 7, 'nama' => 'BLP Beauty Face Powder', 'harga' => 'Rp 150.000', 'foto' => 'images/makeup_blp_powder.jpg', 'deskripsi' => 'Bedak tabur ringan untuk hasil wajah matte natural.', 'shades' => ['Beige', 'Sand Beige', 'Natural Beige']],
        ['id' => 8, 'nama' => 'Wardah Eyexpert Mascara', 'harga' => 'Rp 78.000', 'foto' => 'images/makeup_wardah_mascara.jpg', 'deskripsi' => 'Mascara yang melentikkan dan memberi volume pada bulu mata.', 'shades' => ['Black']],
        ['id' => 9, 'nama' => 'Make Over Hyperblack Eyeliner', 'harga' => 'Rp 105.000', 'foto' => 'images/makeup_makeover_eyeliner.jpg', 'deskripsi' => 'Eyeliner spidol dengan warna hitam pekat dan ujung presisi.', 'shades' => ['Hyper Black']],
        ['id' => 10, 'nama' => 'Emina Cheek Lit Blush On', 'harga' => 'Rp 38.000', 'foto' => 'images/makeup_emina_blush.jpg', 'deskripsi' => 'Blush on powder untuk rona pipi segar merona.', 'shades' => ['Cherry Blossom', 'Marshmallow Lady', 'Violet Berry']],
        ['id' => 11, 'nama' => 'Somethinc Holyshield Sunscreen', 'harga' => 'Rp 69.000', 'foto' => 'images/makeup_somethinc_sunscreen.jpg', 'deskripsi' => 'Sunscreen SPF 50+ PA++++ dengan tekstur ringan dan tidak lengket.', 'shades' => ['-']],
        ['id' => 12, 'nama' => 'Luxcrime Setting Spray', 'harga' => 'Rp 95.000', 'foto' => 'images/makeup_luxcrime_settingspray.jpg', 'deskripsi' => 'Setting spray untuk mengunci makeup agar tahan lama.', 'shades' => ['Glow', 'Matte']],
        ['id' => 13, 'nama' => 'ESQA Flawless Liquid Concealer', 'harga' => 'Rp 165.000', 'foto' => 'images/makeup_esqa_concealer.jpg', 'deskripsi' => 'Concealer cair full-coverage yang ringan dan mudah dibaurkan.', 'shades' => ['Custard', 'Vanilla', 'Caramel']],
        ['id' => 14, 'nama' => 'SASC Ultimatte Lip Liquid', 'harga' => 'Rp 129.500', 'foto' => 'images/makeup_sasc_lipliquid.jpg', 'deskripsi' => 'Lip liquid matte yang nyaman dan tidak kering di bibir.', 'shades' => ['Miraculous', 'Antoinette', 'Magnificent']],
        ['id' => 15, 'nama' => 'Dear Me Beauty Airy Poreless Powder', 'harga' => 'Rp 100.000', 'foto' => 'images/makeup_dearme_powder.jpg', 'deskripsi' => 'Bedak tabur ringan untuk hasil \'airbrushed\' dan \'poreless\'.', 'shades' => ['Translucent']],
        ['id' => 16, 'nama' => 'Rollover Reaction Lip & Cheek Stain', 'harga' => 'Rp 119.000', 'foto' => 'images/makeup_rollover_stain.jpg', 'deskripsi' => 'Pewarna bibir dan pipi serbaguna dengan tekstur gel.', 'shades' => ['Saddie', 'Orla', 'Thulian']],
        ['id' => 17, 'nama' => 'Avoskin Miraculous Refining Toner', 'harga' => 'Rp 190.000', 'foto' => 'images/makeup_avoskin_toner.jpg', 'deskripsi' => 'Toner eksfoliasi dengan AHA, BHA, dan PHA untuk kulit lebih cerah.', 'shades' => ['-']],
        ['id' => 18, 'nama' => 'Make Over Crayon Contour', 'harga' => 'Rp 115.000', 'foto' => 'images/makeup_makeover_contour.jpg', 'deskripsi' => 'Kontur stik creamy untuk mempertegas fitur wajah.', 'shades' => ['01 Brown', '02 Dark Brown']],
        ['id' => 19, 'nama' => 'Wardah Instaperfect Pressed Powder', 'harga' => 'Rp 120.000', 'foto' => 'images/makeup_wardah_instaperfect.jpg', 'deskripsi' => 'Bedak padat \'luminous\' yang memberikan efek \'glowing\'.', 'shades' => ['Fair', 'Natural', 'Sand']],
        ['id' => 20, 'nama' => 'ESQA Goddess Eyeshadow Palette', 'harga' => 'Rp 245.000', 'foto' => 'images/makeup_esqa_eyeshadow.jpg', 'deskripsi' => 'Eyeshadow 9 warna (matte & shimmer) dengan pigmentasi tinggi.', 'shades' => ['Bronze', 'Peach']],
    ];
    return view('produk', compact('produk'));
})->name('produk');

// Halaman Detail Pembelian (20 PRODUK)
Route::get('/produk/{id}', function ($id) {
    $produk = [
        1 => ['nama' => 'Wardah Matte Lip Cream', 'harga' => 'Rp 62.000', 'foto' => 'images/makeup_wardah_lipcream.jpg', 'deskripsi' => 'Lip cream velvet matte dengan formula ringan dan tahan lama.', 'shades' => ['03 See You Latte', '09 Mauve On', '11 Brown Creator']],
        2 => ['nama' => 'Make Over Powerstay Foundation', 'harga' => 'Rp 175.000', 'foto' => 'images/makeup_makeover_foundation.jpg', 'deskripsi' => 'Foundation cair matte, tahan hingga 24 jam dengan coverage tinggi.', 'shades' => ['N10 Marble', 'W22 Warm Ivory', 'N30 Natural Beige']],
        3 => ['nama' => 'Emina Creamy Tint', 'harga' => 'Rp 44.000', 'foto' => 'images/makeup_emina_tint.jpg', 'deskripsi' => 'Lip tint dengan tekstur creamy dan hasil akhir semi-matte.', 'shades' => ['01 Brick Town', '03 Cherry Soda', '05 Peach Please']],
        4 => ['nama' => 'Somethinc Copy Paste Cushion', 'harga' => 'Rp 185.000', 'foto' => 'images/makeup_somethinc_cushion.jpg', 'deskripsi' => 'Cushion viral dengan coverage tinggi dan hasil akhir flawless.', 'shades' => ['C01 Perle', 'W02 Serene', 'N03 Nina']],
        5 => ['nama' => 'Luxcrime Blur & Cover Primer', 'harga' => 'Rp 110.000', 'foto' => 'images/makeup_luxcrime_primer.jpg', 'deskripsi' => 'Primer untuk menyamarkan pori-pori dan membuat makeup tahan lama.', 'shades' => ['Translucent']],
        6 => ['nama' => 'Rose All Day Lip Gloss', 'harga' => 'Rp 145.000', 'foto' => 'images/makeup_rad_gloss.jpg', 'deskripsi' => 'Lip gloss non-lengket dengan hasil kilau sehat.', 'shades' => ['Glow', 'Pop', 'Chill']],
        7 => ['nama' => 'BLP Beauty Face Powder', 'harga' => 'Rp 150.000', 'foto' => 'images/makeup_blp_powder.jpg', 'deskripsi' => 'Bedak tabur ringan untuk hasil wajah matte natural.', 'shades' => ['Beige', 'Sand Beige', 'Natural Beige']],
        8 => ['nama' => 'Wardah Eyexpert Mascara', 'harga' => 'Rp 78.000', 'foto' => 'images/makeup_wardah_mascara.jpg', 'deskripsi' => 'Mascara yang melentikkan dan memberi volume pada bulu mata.', 'shades' => ['Black']],
        9 => ['nama' => 'Make Over Hyperblack Eyeliner', 'harga' => 'Rp 105.000', 'foto' => 'images/makeup_makeover_eyeliner.jpg', 'deskripsi' => 'Eyeliner spidol dengan warna hitam pekat dan ujung presisi.', 'shades' => ['Hyper Black']],
        10 => ['nama' => 'Emina Cheek Lit Blush On', 'harga' => 'Rp 38.000', 'foto' => 'images/makeup_emina_blush.jpg', 'deskripsi' => 'Blush on powder untuk rona pipi segar merona.', 'shades' => ['Cherry Blossom', 'Marshmallow Lady', 'Violet Berry']],
        11 => ['nama' => 'Somethinc Holyshield Sunscreen', 'harga' => 'Rp 69.000', 'foto' => 'images/makeup_somethinc_sunscreen.jpg', 'deskripsi' => 'Sunscreen SPF 50+ PA++++ dengan tekstur ringan dan tidak lengket.', 'shades' => ['-']],
        12 => ['nama' => 'Luxcrime Setting Spray', 'harga' => 'Rp 95.000', 'foto' => 'images/makeup_luxcrime_settingspray.jpg', 'deskripsi' => 'Setting spray untuk mengunci makeup agar tahan lama.', 'shades' => ['Glow', 'Matte']],
        13 => ['nama' => 'ESQA Flawless Liquid Concealer', 'harga' => 'Rp 165.000', 'foto' => 'images/makeup_esqa_concealer.jpg', 'deskripsi' => 'Concealer cair full-coverage yang ringan dan mudah dibaurkan.', 'shades' => ['Custard', 'Vanilla', 'Caramel']],
        14 => ['nama' => 'SASC Ultimatte Lip Liquid', 'harga' => 'Rp 129.500', 'foto' => 'images/makeup_sasc_lipliquid.jpg', 'deskripsi' => 'Lip liquid matte yang nyaman dan tidak kering di bibir.', 'shades' => ['Miraculous', 'Antoinette', 'Magnificent']],
        15 => ['nama' => 'Dear Me Beauty Airy Poreless Powder', 'harga' => 'Rp 100.000', 'foto' => 'images/makeup_dearme_powder.jpg', 'deskripsi' => 'Bedak tabur ringan untuk hasil \'airbrushed\' dan \'poreless\'.', 'shades' => ['Translucent']],
        16 => ['nama' => 'Rollover Reaction Lip & Cheek Stain', 'harga' => 'Rp 119.000', 'foto' => 'images/makeup_rollover_stain.jpg', 'deskripsi' => 'Pewarna bibir dan pipi serbaguna dengan tekstur gel.', 'shades' => ['Saddie', 'Orla', 'Thulian']],
        17 => ['nama' => 'Avoskin Miraculous Refining Toner', 'harga' => 'Rp 190.000', 'foto' => 'images/makeup_avoskin_toner.jpg', 'deskripsi' => 'Toner eksfoliasi dengan AHA, BHA, dan PHA untuk kulit lebih cerah.', 'shades' => ['-']],
        18 => ['nama' => 'Make Over Crayon Contour', 'harga' => 'Rp 115.000', 'foto' => 'images/makeup_makeover_contour.jpg', 'deskripsi' => 'Kontur stik creamy untuk mempertegas fitur wajah.', 'shades' => ['01 Brown', '02 Dark Brown']],
        19 => ['nama' => 'Wardah Instaperfect Pressed Powder', 'harga' => 'Rp 120.000', 'foto' => 'images/makeup_wardah_instaperfect.jpg', 'deskripsi' => 'Bedak padat \'luminous\' yang memberikan efek \'glowing\'.', 'shades' => ['Fair', 'Natural', 'Sand']],
        20 => ['nama' => 'ESQA Goddess Eyeshadow Palette', 'harga' => 'Rp 245.000', 'foto' => 'images/makeup_esqa_eyeshadow.jpg', 'deskripsi' => 'Eyeshadow 9 warna (matte & shimmer) dengan pigmentasi tinggi.', 'shades' => ['Bronze', 'Peach']],
    ];
    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }
    $detail = $produk[$id];
    return view('detail', compact('detail', 'id')); 
})->name('produk.detail');

// Logout
Route::get('/logout', function () {
    return redirect()->route('beranda');
})->name('logout');

// Route Halaman Sukses
Route::get('/produk/{id}/sukses', function ($id, Request $request) {
    $produk = [
        // Data di sini HARUS sama persis dengan yang di atas
        1 => ['nama' => 'Wardah Matte Lip Cream', 'harga' => 'Rp 62.000', 'foto' => 'images/makeup_wardah_lipcream.jpg', 'deskripsi' => 'Lip cream velvet matte dengan formula ringan dan tahan lama.', 'shades' => ['03 See You Latte', '09 Mauve On', '11 Brown Creator']],
        2 => ['nama' => 'Make Over Powerstay Foundation', 'harga' => 'Rp 175.000', 'foto' => 'images/makeup_makeover_foundation.jpg', 'deskripsi' => 'Foundation cair matte, tahan hingga 24 jam dengan coverage tinggi.', 'shades' => ['N10 Marble', 'W22 Warm Ivory', 'N30 Natural Beige']],
        3 => ['nama' => 'Emina Creamy Tint', 'harga' => 'Rp 44.000', 'foto' => 'images/makeup_emina_tint.jpg', 'deskripsi' => 'Lip tint dengan tekstur creamy dan hasil akhir semi-matte.', 'shades' => ['01 Brick Town', '03 Cherry Soda', '05 Peach Please']],
        4 => ['nama' => 'Somethinc Copy Paste Cushion', 'harga' => 'Rp 185.000', 'foto' => 'images/makeup_somethinc_cushion.jpg', 'deskripsi' => 'Cushion viral dengan coverage tinggi dan hasil akhir flawless.', 'shades' => ['C01 Perle', 'W02 Serene', 'N03 Nina']],
        5 => ['nama' => 'Luxcrime Blur & Cover Primer', 'harga' => 'Rp 110.000', 'foto' => 'images/makeup_luxcrime_primer.jpg', 'deskripsi' => 'Primer untuk menyamarkan pori-pori dan membuat makeup tahan lama.', 'shades' => ['Translucent']],
        6 => ['nama' => 'Rose All Day Lip Gloss', 'harga' => 'Rp 145.000', 'foto' => 'images/makeup_rad_gloss.jpg', 'deskripsi' => 'Lip gloss non-lengket dengan hasil kilau sehat.', 'shades' => ['Glow', 'Pop', 'Chill']],
        7 => ['nama' => 'BLP Beauty Face Powder', 'harga' => 'Rp 150.000', 'foto' => 'images/makeup_blp_powder.jpg', 'deskripsi' => 'Bedak tabur ringan untuk hasil wajah matte natural.', 'shades' => ['Beige', 'Sand Beige', 'Natural Beige']],
        8 => ['nama' => 'Wardah Eyexpert Mascara', 'harga' => 'Rp 78.000', 'foto' => 'images/makeup_wardah_mascara.jpg', 'deskripsi' => 'Mascara yang melentikkan dan memberi volume pada bulu mata.', 'shades' => ['Black']],
        9 => ['nama' => 'Make Over Hyperblack Eyeliner', 'harga' => 'Rp 105.000', 'foto' => 'images/makeup_makeover_eyeliner.jpg', 'deskripsi' => 'Eyeliner spidol dengan warna hitam pekat dan ujung presisi.', 'shades' => ['Hyper Black']],
        10 => ['nama' => 'Emina Cheek Lit Blush On', 'harga' => 'Rp 38.000', 'foto' => 'images/makeup_emina_blush.jpg', 'deskripsi' => 'Blush on powder untuk rona pipi segar merona.', 'shades' => ['Cherry Blossom', 'Marshmallow Lady', 'Violet Berry']],
        11 => ['nama' => 'Somethinc Holyshield Sunscreen', 'harga' => 'Rp 69.000', 'foto' => 'images/makeup_somethinc_sunscreen.jpg', 'deskripsi' => 'Sunscreen SPF 50+ PA++++ dengan tekstur ringan dan tidak lengket.', 'shades' => ['-']],
        12 => ['nama' => 'Luxcrime Setting Spray', 'harga' => 'Rp 95.000', 'foto' => 'images/makeup_luxcrime_settingspray.jpg', 'deskripsi' => 'Setting spray untuk mengunci makeup agar tahan lama.', 'shades' => ['Glow', 'Matte']],
        13 => ['nama' => 'ESQA Flawless Liquid Concealer', 'harga' => 'Rp 165.000', 'foto' => 'images/makeup_esqa_concealer.jpg', 'deskripsi' => 'Concealer cair full-coverage yang ringan dan mudah dibaurkan.', 'shades' => ['Custard', 'Vanilla', 'Caramel']],
        14 => ['nama' => 'SASC Ultimatte Lip Liquid', 'harga' => 'Rp 129.500', 'foto' => 'images/makeup_sasc_lipliquid.jpg', 'deskripsi' => 'Lip liquid matte yang nyaman dan tidak kering di bibir.', 'shades' => ['Miraculous', 'Antoinette', 'Magnificent']],
        15 => ['nama' => 'Dear Me Beauty Airy Poreless Powder', 'harga' => 'Rp 100.000', 'foto' => 'images/makeup_dearme_powder.jpg', 'deskripsi' => 'Bedak tabur ringan untuk hasil \'airbrushed\' dan \'poreless\'.', 'shades' => ['Translucent']],
        16 => ['nama' => 'Rollover Reaction Lip & Cheek Stain', 'harga' => 'Rp 119.000', 'foto' => 'images/makeup_rollover_stain.jpg', 'deskripsi' => 'Pewarna bibir dan pipi serbaguna dengan tekstur gel.', 'shades' => ['Saddie', 'Orla', 'Thulian']],
        17 => ['nama' => 'Avoskin Miraculous Refining Toner', 'harga' => 'Rp 190.000', 'foto' => 'images/makeup_avoskin_toner.jpg', 'deskripsi' => 'Toner eksfoliasi dengan AHA, BHA, dan PHA untuk kulit lebih cerah.', 'shades' => ['-']],
        18 => ['nama' => 'Make Over Crayon Contour', 'harga' => 'Rp 115.000', 'foto' => 'images/makeup_makeover_contour.jpg', 'deskripsi' => 'Kontur stik creamy untuk mempertegas fitur wajah.', 'shades' => ['01 Brown', '02 Dark Brown']],
        19 => ['nama' => 'Wardah Instaperfect Pressed Powder', 'harga' => 'Rp 120.000', 'foto' => 'images/makeup_wardah_instaperfect.jpg', 'deskripsi' => 'Bedak padat \'luminous\' yang memberikan efek \'glowing\'.', 'shades' => ['Fair', 'Natural', 'Sand']],
        20 => ['nama' => 'ESQA Goddess Eyeshadow Palette', 'harga' => 'Rp 245.000', 'foto' => 'images/makeup_esqa_eyeshadow.jpg', 'deskripsi' => 'Eyeshadow 9 warna (matte & shimmer) dengan pigmentasi tinggi.', 'shades' => ['Bronze', 'Peach']],
    ];
    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }
    $item = $produk[$id]; 
    
    $selectedShade = $request->input('shade'); 
    
    return view('sukses', compact('item', 'selectedShade')); 
})->name('produk.sukses');