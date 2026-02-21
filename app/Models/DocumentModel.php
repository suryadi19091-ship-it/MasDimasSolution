<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table = 'documents';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['service_request_id', 'requirement_id', 'doc_type', 'file_path', 'original_name', 'file_type', 'uploaded_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'service_request_id' => 'required|integer',
        'file_path' => 'required',
        'original_name' => 'required',
    ];
    protected $skipValidation = false;

    /**
     * Get documents by service request id
     */
    public function getByRequestId(int $requestId)
    {
        return $this->where('service_request_id', $requestId)->findAll();
    }

    /**
     * Save uploaded document
     */
    public function saveDocument(int $requestId, $file, int $requirementId = null)
    {
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/documents', $newName);

        return $this->insert([
            'service_request_id' => $requestId,
            'requirement_id' => $requirementId,
            'file_path' => 'uploads/documents/' . $newName,
            'original_name' => $file->getClientName(),
            'file_type' => $file->getClientMimeType(),
            'uploaded_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Save document with type
     */
    public function saveDocumentWithType(int $requestId, $file, string $docType, int $requirementId = null)
    {
        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/documents', $newName);

        return $this->insert([
            'service_request_id' => $requestId,
            'requirement_id' => $requirementId,
            'doc_type' => $docType,
            'file_path' => 'uploads/documents/' . $newName,
            'original_name' => $file->getClientName(),
            'file_type' => $file->getClientMimeType(),
            'uploaded_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
