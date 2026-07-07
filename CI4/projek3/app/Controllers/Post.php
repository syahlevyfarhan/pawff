<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PostModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Post extends BaseController
{
    // tampil semua post
    public function index()
    {
        $post = new PostModel();

        $data['posts'] = $post
            ->where('status', 'published')
            ->orderBy('tanggal_acara', 'ASC') // urut acara
            ->findAll();

        return view('post', $data);
    }

    // form tambah post
    public function new()
    {
        return view('admin_post_create');
    }

    // simpan post
    public function save()
    {
        $model = new PostModel();

        $tanggal = $this->request->getPost('tanggal_acara');

        $model->save([
            'title' => $this->request->getPost('title'),
            'slug' => url_title($this->request->getPost('title'), '-', true),
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status'),
            'tanggal_acara' => $tanggal 
                ? date('Y-m-d H:i:s', strtotime($tanggal)) 
                : null,
        ]);

        return redirect()->to('/');
    }

    // detail post
    public function viewPost($slug)
    {
        $post = new PostModel();

        $data['post'] = $post->where([
            'slug' => $slug,
            'status' => 'published'
        ])->first();

        if (!$data['post']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('post_detail', $data);
    }
}