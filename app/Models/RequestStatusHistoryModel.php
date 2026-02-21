<?php

namespace App\Models;

use CodeIgniter\Model;

class RequestStatusHistoryModel extends Model
{
    protected $table = 'request_status_history';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['service_request_id', 'status', 'notes', 'photo_proof', 'changed_by'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    /**
     * Get history by request id
     */
    public function getByRequestId(int $requestId)
    {
        return $this->select('request_status_history.*, users.name as changed_by_name')
            ->join('users', 'users.id = request_status_history.changed_by')
            ->where('service_request_id', $requestId)
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    /**
     * Get status label
     */
    public static function getStatusLabel(string $status): string
    {
        $labels = [
            'menunggu_estimasi' => 'Menunggu Estimasi',
            'estimasi_dikirim' => 'Estimasi Dikirim',
            'disetujui' => 'Disetujui Customer',
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'pembayaran_dikonfirmasi' => 'Pembayaran Dikonfirmasi',
            'upload_dokumen' => 'Upload Dokumen',
            'masuk_birojasa' => 'Berkas Masuk Birojasa',
            'masuk_samsat' => 'Berkas Masuk Samsat',
            'selesai_pengurusan' => 'Selesai Pengurusan',
            'cabut_berkas' => 'Cabut Berkas Samsat Asal',
            'masuk_samsat_tujuan' => 'Berkas Masuk Samsat Tujuan',
            'selesai' => 'Telah Selesai',
            'menunggu_konfirmasi' => 'Konfirmasi Pengambilan',
            'diantar' => 'Sedang Diantar',
            'diambil' => 'Sudah Diambil',
            'dibatalkan' => 'Dibatalkan',
            'pending' => 'Menunggu Proses',
            'diproses' => 'Sedang Diproses',
        ];
        return $labels[$status] ?? $status;
    }

    /**
     * Get status color class
     */
    public static function getStatusColor(string $status): string
    {
        $colors = [
            'menunggu_estimasi' => 'warning',
            'estimasi_dikirim' => 'info',
            'disetujui' => 'primary',
            'menunggu_pembayaran' => 'warning',
            'pembayaran_dikonfirmasi' => 'success',
            'upload_dokumen' => 'info',
            'masuk_birojasa' => 'info',
            'masuk_samsat' => 'info',
            'selesai_pengurusan' => 'success',
            'cabut_berkas' => 'info',
            'masuk_samsat_tujuan' => 'info',
            'selesai' => 'success',
            'menunggu_konfirmasi' => 'primary',
            'diantar' => 'info',
            'diambil' => 'success',
            'dibatalkan' => 'danger',
            'pending' => 'warning',
            'diproses' => 'info',
        ];
        return $colors[$status] ?? 'secondary';
    }
}
