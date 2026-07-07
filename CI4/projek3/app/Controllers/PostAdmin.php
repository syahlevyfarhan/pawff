<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PostModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class PostAdmin extends BaseController
{
    public function index()
    {
        $post = new PostModel();
        $data['posts'] = $post->findAll();
        return view('admin/admin_post_list', $data);
    }

    //--------------------------------------------------------------

    public function preview($id)
    {
        $post = new PostModel();
        $data['post'] = $post->where('id', $id)->first();

        if (!$data['post']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('post_detail', $data);
    }

    //--------------------------------------------------------------

    public function create()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'title' => 'required'
        ]);

        $isDataValid = $validation->withRequest($this->request)->run();

        if ($isDataValid) {

            $post = new PostModel();

            $tanggal = $this->request->getPost('tanggal_acara');

            $post->insert([
                "title" => $this->request->getPost('title'),
                "content" => $this->request->getPost('content'),
                "status" => $this->request->getPost('status'),
                "slug" => url_title($this->request->getPost('title'), '-', true),

                // 🔥 FIX UTAMA
                "tanggal_acara" => $tanggal 
                    ? date('Y-m-d H:i:s', strtotime($tanggal)) 
                    : null,
            ]);

            return redirect()->to('admin/post');
        }

        return view('admin/admin_post_create');
    }

    //--------------------------------------------------------------

    public function edit($id)
    {
        $post = new PostModel();
        $data['post'] = $post->where('id', $id)->first();

        $validation = \Config\Services::validation();
        $validation->setRules([
            'id' => 'required',
            'title' => 'required'
        ]);

        $isDataValid = $validation->withRequest($this->request)->run();

        if ($isDataValid) {

            $tanggal = $this->request->getPost('tanggal_acara');

            $post->update($id, [
                "title" => $this->request->getPost('title'),
                "content" => $this->request->getPost('content'),
                "status" => $this->request->getPost('status'),

                // 🔥 FIX JUGA DI EDIT
                "tanggal_acara" => $tanggal 
                    ? date('Y-m-d H:i:s', strtotime($tanggal)) 
                    : null,
            ]);

            return redirect()->to('admin/post');
        }

        return view('admin/admin_post_update', $data);
    }

    //--------------------------------------------------------------

    public function delete($id)
    {
        $post = new PostModel();
        $post->delete($id);
        return redirect()->to('admin/post');
    }
}