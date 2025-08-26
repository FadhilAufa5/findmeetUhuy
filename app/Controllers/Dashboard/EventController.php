<?php

namespace App\Controllers\Dashboard;

use App\Controllers\BaseController;
use App\Models\EventModel;

class EventController extends BaseController
{
    protected $eventModel;
    protected $posterPath = 'public/assets/uploads/posters/';

    public function __construct()
    {
        $this->eventModel = new EventModel();
        helper(['form', 'url']);
        helper('text');

    }

    public function index()
    {
        $data = [
            'title' => 'Event',
            'link' => 'dashboard/event',
            'data' => $this->eventModel->findAll()
        ];
        return view('dashboard/index', $data);
    }

    public function new()
    {
        return view('dashboard/new', [
            'title' => 'Event',
            'link' => 'dashboard/event'
        ]);
    }

    public function create()
    {
        if (!$this->validate([
            'name' => 'required',
            'category' => 'required',
            'location' => 'required',
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'price' => 'required|numeric',
            'poster' => 'uploaded[poster]|max_size[poster,2048]|is_image[poster]',
            'description' => 'required'
        ])) {
            return redirect()->back()->withInput();
        }

        $poster = $this->request->getFile('poster');
        $posterName = $poster->isValid() ? $poster->getRandomName() : 'default.png';
        if ($poster->isValid()) {
            $poster->move($this->posterPath, $posterName);
        }

        $this->eventModel->insert([
            'name' => $this->request->getPost('name'),
            'category' => $this->request->getPost('category'),
            'location' => $this->request->getPost('location'),
            'date' => $this->request->getPost('date'),
            'start_time' => $this->request->getPost('start_time'),
            'end_time' => $this->request->getPost('end_time'),
            'price' => $this->request->getPost('price'),
            'poster' => $posterName,
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to(base_url('dashboard/event'))->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $event = $this->eventModel->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('dashboard/edit', [
            'title' => 'Event',
            'link' => 'dashboard/event',
            'data' => $event
        ]);
    }

    public function update($id)
    {
        $event = $this->eventModel->find($id);
        if (!$event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name' => 'required',
            'category' => 'required',
            'location' => 'required',
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'price' => 'required|numeric',
            'description' => 'required'
        ];

        if ($this->request->getFile('poster')->isValid()) {
            $rules['poster'] = 'max_size[poster,2048]|is_image[poster]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $poster = $this->request->getFile('poster');
        $posterName = $event['poster'];

        if ($poster->isValid()) {
            $posterName = $poster->getRandomName();
            $poster->move($this->posterPath, $posterName);
            if (file_exists($this->posterPath . $event['poster']) && $event['poster'] != 'default.png') {
                unlink($this->posterPath . $event['poster']);
            }
        }

        $this->eventModel->update($id, [
            'name' => $this->request->getPost('name'),
            'category' => $this->request->getPost('category'),
            'location' => $this->request->getPost('location'),
            'date' => $this->request->getPost('date'),
            'start_time' => $this->request->getPost('start_time'),
            'end_time' => $this->request->getPost('end_time'),
            'price' => $this->request->getPost('price'),
            'poster' => $posterName,
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to(base_url('dashboard/event'))->with('success', 'Event berhasil diupdate.');
    }

    public function delete($id)
    {
        $event = $this->eventModel->find($id);
        if ($event) {
            if (file_exists($this->posterPath . $event['poster']) && $event['poster'] != 'default.png') {
                unlink($this->posterPath . $event['poster']);
            }
            $this->eventModel->delete($id);
        }

        return redirect()->to(base_url('dashboard/event'))->with('success', 'Event berhasil dihapus.');
    }
}
