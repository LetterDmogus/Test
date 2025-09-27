<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataModel;

class DataControl extends Controller
{
    function showBarang()
    {
        if (session('id') > 0) {
            $model = new DataModel();
            $barang = $model->getData('barang');
            return view('databarang', ['barang' => $barang]);
        } else {
            return abort(404);
        }
    }
    function showUser()
    {
        if (session('id') > 0 && session('level') < 2) {
            $model = new DataModel();
            $data = $model->getData('amigos');
            return view('datauser', ['user' => $data]);
        } else {
            return abort(404);
        }
    }
    function showLog()
    {
        if (session('id') > 0) {
            $model = new DataModel();
            $databarang = $model->getJoinMulti(
                'log',
                'barang',
                'amigos',
                ['log.itemid', 'barang.id', 'log.userid', 'amigos.id'],
                ['log.*', 'amigos.username', 'barang.Nama_barang']
            );
            //$databarang = $model->getLog();

            return view('datalog', ['barang' => $databarang]);
        } else {
            return abort(404);
        }
    }
    function index()
    {
        return view('home');

    }
    function showLogin()
    {
        if (!session('id')) {
            return view('login');
        } else {
            return redirect('/');
        }
    }

    function showEdit($id)
    {
        if (session('id') > 0) {
            $model = new DataModel();
            $valid = array('id' => $id);
            $kategori = $model->getData('kategori');
            $data = $model->getWhere('barang', $valid);
            return view('edit.editbarang', ['data' => $data], ['kategori' => $kategori]);
        } else {
            return abort(404);
        }
    }

    function showEditUser($id)
    {
        if (session('id') > 0 && session('level') == 1) {
            $model = new DataModel();
            $valid = array('id' => $id);
            $level = $model->getData('level');
            $data = $model->getWhere('amigos', $valid);
            return view('edit.edituser', ['data' => $data], ['level' => $level]);
        } else {
            return abort(404);
        }
    }
    function showEditLog($id)
    {
        if (session('id') > 0 && session('level') == 1) {
            $model = new DataModel();
            $valid = array('log.id' => $id);
            $log = $model->getJoinWhere(
                'log',
                'barang',
                'amigos',
                ['log.itemid', 'barang.id', 'log.userid', 'amigos.id'],
                ['log.*', 'amigos.username', 'barang.Nama_barang'],
                $valid
            );
            $user = $model->getData('amigos');
            $barang = $model->getData('barang');
            return view('edit.editlog', ['log' => $log],['user' => $user],['barang' => $barang]);
        } else {
            return abort(404);
        }
    }
    function showTambahLog()
    {
        if (session('id') > 0) {
            $model = new DataModel();
            $user = $model->getData('amigos');
            $barang = $model->getData('barang');
            return view('edit.tambahlog', ['user' => $user], ['barang' => $barang]);
        } else {
            return abort(404);
        }
    }

    function showTambah()
    {
        if (session('id') > 0) {
            $model = new DataModel();
            $kategori = $model->getData('kategori');
            return view('edit.tambahbarang', ['kategori' => $kategori]);
        } else {
            return abort(404);
        }
    }
    function showTambahUser()
    {
        if (session('id') > 0 && session('level') == 1) {
            $model = new DataModel();
            $level = $model->getData('level');
            return view('edit.tambahuser', ['level' => $level]);
        } else {
            return abort(404);
        }
    }

    function tambah(Request $request)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        $path = null;
        if ($request->hasFile('foto')) {
            // Store in storage/app/public/photos
            $path = $request->file('foto')->store('images', 'public');
        }

        $model = new DataModel();
        $data = array(
            'Nama_Barang' => $request->input('barang'),
            'Harga' => $request->input('harga'),
            'Stok' => $request->input('stok'),
            'Kategori' => $request->input('kategori'),
            'foto' => $path
        );
        $model->insertData('barang', $data);
        return redirect('barang');
    }

    function tambahuser(Request $request)
    {
        $model = new DataModel();
        $data = array(
            'username' => $request->input('username'),
            'password' => $request->input('password'),
            'email' => $request->input('email'),
            'level' => $request->input('level'),
        );
        $model->insertData('amigos', $data);
        return redirect('user');
    }
    function tambahlog(Request $request)
    {
        $model = new DataModel();
        $data = array(
            'userid' => $request->input('namauser'),
            'itemid' => $request->input('namabarang'),
            'amount' => $request->input('jumlah'),
            'created_at' => now()
        );
        $model->insertData('log', $data);
        return redirect('log');
    }

    function hapus(Request $request, $id, $table)
    {
        $where = ['id' => $id];
        $model = new DataModel();
        $model->deleteData($table, $where);
        return redirect()->back();
    }

    function edit(Request $request)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $valid = array(
            'Nama_barang' => $request->input('barang'),
            'Harga' => $request->input('harga'),
            'Stok' => $request->input('stok'),
            'Kategori' => $request->input('kategori')
        );
        $where = array('id' => $request->input('id'));
        $model = new DataModel();

        $select = $model->getWhere('barang', $where);
        if ($request->hasFile('Foto')) {
            // Optionally delete old photo
            if ($select->Foto && \Storage::disk('public')->exists($select->Foto)) {
                \Storage::disk('public')->delete($select->Foto);
            }

            // Store new one
            $path = $request->file('Foto')->store('images', 'public');
            $select->Foto = $path;
            $valid['Foto'] = $path;
        }

        $model->updateData('barang', $valid, $where);
        return redirect('barang');
    }

    function edituser(Request $request)
    {
        $valid = array(
            'username' => $request->input('username'),
            'level' => $request->input('level'),
            'email' => $request->input('email'),
            'no_telp' => $request->input('no_telp'),
            'alamat' => $request->input('alamat'),
            'tanggal_lahir' => $request->input('tanggal_lahir')
        );
        $where = array('id' => $request->input('id'));
        $model = new DataModel();
        $model->updateData('amigos', $valid, $where);
        return redirect('user');
    }
    function editlog(Request $request)
    {
        $valid = array(
            'userid' => $request->input('username'),
            'amount' => $request->input('amount'),
        );
        $where = array('id' => $request->input('id'));
        $model = new DataModel();
        $model->updateData('log', $valid, $where);
        return redirect('log');
    }

    function login(Request $request)
    {
        $username = $request->input('username');
        $credentials = [
            'username' => $username,
            'password' => $request->input('password')
        ];
        $model = new DataModel();
        $user = $model->getWhere('amigos', $credentials);

        if ($user && $username === $user->username) {
            $request->session()->put('username', $username);
            $request->session()->put('id', $user->id);
            $request->session()->put('level', $user->level);
            return redirect()->route('home');
        } else {
            return redirect()->route('login')->with('error', 'Invalid username or password');
        }
    }
    function logout(Request $request)
    {
        $request->session()->flush();
        // Logic for logging out the user (e.g., clearing session data)
        return redirect()->route('login')->with('success', 'Logged out successfully');
    }

}
