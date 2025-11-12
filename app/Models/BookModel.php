<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['title', 'author', 'published'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    private function _get_datatables_query($postData)
    {
        $builder = $this->builder();
        $builder->select('*');

        // Search
        if (!empty($postData['search']['value'])) {
            $searchValue = $postData['search']['value'];
            $builder->groupStart()
                    ->like('title', $searchValue)
                    ->orLike('author', $searchValue)
                    ->orLike('published', $searchValue)
                    ->groupEnd();
        }

        // Order
        if (isset($postData['order'])) {
            $columnIndex = $postData['order'][0]['column']; // column index
            $columnName = $postData['columns'][$columnIndex]['data']; // column name
            $columnSortOrder = $postData['order'][0]['dir']; // asc or desc

             $validColumns = ['id', 'title', 'author', 'published']; // actual DB columns only

            if (in_array($columnName, $validColumns)) {
                $builder->orderBy($columnName, $columnSortOrder);
            } else {
                $builder->orderBy('id', 'DESC');
            }
        } else {
            $builder->orderBy('id', 'DESC');
        }

        return $builder;
    }

    public function getRows($postData)
    {
        $builder = $this->_get_datatables_query($postData);
        if ($postData['length'] != -1) {
            $builder->limit($postData['length'], $postData['start']);
        }
        $query = $builder->get();
        return $query->getResult();
    }

    public function countFiltered($postData)
    {
        $builder = $this->_get_datatables_query($postData);
        return $builder->countAllResults();
    }
}
