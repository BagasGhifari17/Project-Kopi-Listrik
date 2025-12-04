<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Location;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect; // Tambahkan ini

class AdminController extends Controller
{
    // Fungsi pembantu untuk menentukan Model
    protected function resolveModel($modelName)
    {
        $map = [
            'menu' => Menu::class,
            'lokasi' => Location::class,
            'testimoni' => Testimonial::class,
            // NEWS DIHAPUS
        ];

        if (!isset($map[$modelName])) {
             abort(404, 'Model tidak ditemukan.');
        }
        return $map[$modelName];
    }
    
    // Fungsi pembantu untuk mendapatkan rute redirect
    protected function getRedirectRoute($modelName)
    {
        return Redirect::route('admin.' . $modelName . '.index');
    }
    
    // --- AUTHENTICATION LOGIC (BARU) ---

    /**
     * Menampilkan formulir login.
     */
    public function showLoginForm()
    {
        if (session()->has('admin_logged_in')) {
            return Redirect::route('admin.menu.index');
        }
        // Mengirimkan modelName 'login' untuk conditional rendering di crud.blade.php
        return view('admin.crud', ['modelName' => 'login', 'data' => null, 'item' => null]);
    }

    /**
     * Memproses permintaan autentikasi.
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'id' => 'required',
            'password' => 'required',
        ]);

        // KREDENSIAL HARDCODED
        if ($credentials['id'] === 'admin' && $credentials['password'] === '123') {
            session(['admin_logged_in' => true]);
            return Redirect::route('admin.menu.index');
        }

        return back()->withErrors([
            'id' => 'ID atau Password salah.',
        ])->onlyInput('id');
    }

    /**
     * Logout Admin.
     */
    public function logout()
    {
        session()->forget('admin_logged_in');
        return Redirect::route('admin.login');
    }

    // --- END AUTH LOGIC ---

    /**
     * Menampilkan daftar data. (Index)
     */
    public function index(Request $request)
    {
        // CEK AUTENTIKASI DITAMBAHKAN
        if (!session()->has('admin_logged_in')) {
            return Redirect::route('admin.login');
        }

        $modelName = $request->route()->defaults['modelName'];
        $modelClass = $this->resolveModel($modelName);
        
        $data = $modelClass::all();

        return view('admin.crud', [
            'modelName' => $modelName,
            'data' => $data,
            'item' => null, 
        ]);
    }

    /**
     * Menyimpan data baru. (Store)
     */
    public function store(Request $request)
    {
        // CEK AUTENTIKASI DITAMBAHKAN
        if (!session()->has('admin_logged_in')) { return Redirect::route('admin.login'); }
        
        $modelName = $request->route()->defaults['modelName'];
        $modelClass = $this->resolveModel($modelName);
        $data = $request->except(['_token', '_method']);

        $rules = $this->getValidationRules($modelName, $request);
        $request->validate($rules);

        if ($modelName === 'menu') {
            $photoPath = $this->handleMenuPhotoUpload($request, null);
            if ($photoPath) {
                $data['photo_path'] = $photoPath;
            }
            unset($data['photo']);
        }

        $modelClass::create($data);
        return $this->getRedirectRoute($modelName)->with('success', ucfirst($modelName) . ' berhasil ditambahkan!');
    }

    /**
     * Menampilkan formulir Edit. (Edit)
     */
    public function edit(Request $request, $id)
    {
        // CEK AUTENTIKASI DITAMBAHKAN
        if (!session()->has('admin_logged_in')) { return Redirect::route('admin.login'); }
        
        $modelName = $request->route()->defaults['modelName'];
        $modelClass = $this->resolveModel($modelName);
        
        $item = $modelClass::findOrFail($id);
        $data = $modelClass::all(); 

        return view('admin.crud', [
            'modelName' => $modelName,
            'data' => $data,
            'item' => $item, 
        ]);
    }

    /**
     * Memperbarui data. (Update)
     */
    public function update(Request $request, $id)
    {
        // CEK AUTENTIKASI DITAMBAHKAN
        if (!session()->has('admin_logged_in')) { return Redirect::route('admin.login'); }
        
        $modelName = $request->route()->defaults['modelName'];
        $modelClass = $this->resolveModel($modelName);
        $item = $modelClass::findOrFail($id);
        $data = $request->except(['_token', '_method']);

        $rules = $this->getValidationRules($modelName, $request, $id);
        $request->validate($rules);

        if ($modelName === 'menu') {
            $photoPath = $this->handleMenuPhotoUpload($request, $item);
            if ($photoPath) {
                $data['photo_path'] = $photoPath;
            }
            unset($data['photo']);
        }
        
        $item->update($data);
        return $this->getRedirectRoute($modelName)->with('success', ucfirst($modelName) . ' berhasil diperbarui!');
    }

    /**
     * Menghapus data. (Destroy)
     */
    public function destroy(Request $request, $id)
    {
        // CEK AUTENTIKASI DITAMBAHKAN
        if (!session()->has('admin_logged_in')) { return Redirect::route('admin.login'); }
        
        $modelName = $request->route()->defaults['modelName'];
        $modelClass = $this->resolveModel($modelName);
        $item = $modelClass::findOrFail($id);

        if ($modelName === 'menu' && $item->photo_path) {
            Storage::disk('public')->delete($item->photo_path);
        }

        $item->delete();
        return $this->getRedirectRoute($modelName)->with('success', ucfirst($modelName) . ' berhasil dihapus!');
    }


    // --- FUNGSI PEMBANTU (Validation/Upload - Tidak Diubah) ---

    protected function getValidationRules($modelName, $request, $id = null)
    {
        switch ($modelName) {
            case 'menu':
                return [
                    'product_name' => 'required|string|max:255',
                    'category' => 'required|in:Kopi Hitam,Kopi Susu,Non Kopi,Teh',
                    'description' => 'required|string',
                    'price' => 'required|integer|min:0',
                    'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                ];
            case 'lokasi':
                return [
                    'name' => 'required|string|max:255',
                    'category' => 'required|in:Situbondo,Bondowoso',
                    'whatsapp_number' => 'required|string|max:15',
                    'address' => 'required|string',
                    'gmaps_link' => 'required|url',
                ];
            case 'testimoni':
                return [
                    'name' => 'required|string|max:255',
                    'message' => 'required|string',
                    'rating' => 'required|integer|min:1|max:5',
                ];
            default:
                return [];
        }
    }

    protected function handleMenuPhotoUpload(Request $request, $item)
    {
        if ($request->hasFile('photo')) {
            if ($item && $item->photo_path) {
                Storage::disk('public')->delete($item->photo_path);
            }
            return $request->file('photo')->store('menu_photos', 'public');
        }
        return null;
    }
}