<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BookModel;

class Books extends BaseController
{
    protected $bookModel; 
    
    public function __construct() 
    { 
        $this->bookModel = new BookModel(); 
    }

    public function index()
    {
        $data['books'] = $this->bookModel->orderBy('id', 'DESC')->findAll();
        echo view('books/index', $data);
    }

    public function ajaxList()
    {
        if (! $this->request->isAJAX()) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $postData = $this->request->getPost(); 
        $bookModel = new BookModel();

        $memData = $bookModel->getRows($postData);
        $data = [];
        $no = $postData['start'];

        foreach ($memData as $row) 
        {
            $no++;

            $data[] = [
                'record_id'=>$no,
                'id'=>$row->id,
                'title'=>esc($row->title),
                'author'=>esc($row->author),
                'published'=>esc($row->published)
            ];
        }

        $output = [
            "draw" => intval($postData['draw']),
            "recordsTotal" => $bookModel->countAll(),
            "recordsFiltered" => $bookModel->countFiltered($postData),
            "data" => $data,
        ];

        return $this->response->setJSON($output);
    }

    public function create()
    {
        echo view('books/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'author' => 'required|min_length[3]|max_length[255]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->bookModel->save([
            'title' => ucfirst($this->request->getPost('title')),
            'author'=> ucfirst($this->request->getPost('author')),
            'published' => $this->request->getPost('published') ?: null,
        ]);

        return redirect()->to('/books')->with('success', 'Book created.');
    }

    public function edit($id = null)
    {
        $book = $this->bookModel->find($id);
        if (! $book) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Book not found: $id");
        }
        echo view('books/edit', ['book' => $book]);
    }

    public function update($id = null)
    {
        if (! $this->request->getMethod() === 'post') {
            return redirect()->to('/books');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'author' => 'required|min_length[3]|max_length[255]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->bookModel->update($id, [
            'title' => ucfirst($this->request->getPost('title')),
            'author'=> ucfirst($this->request->getPost('author')),
            'published' => $this->request->getPost('published') ?: null,
        ]);

        return redirect()->to('/books')->with('success', 'Book updated.');
    }

    public function delete($id = null)
    {
        $this->bookModel->delete($id);
        return redirect()->to('/books')->with('success', 'Book deleted.');
    }

    public function show($id = null)
    {
        $book = $this->bookModel->find($id);
        if (! $book) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Book not found: $id");
        }
        echo view('books/show', ['book' => $book]);
    }
}
