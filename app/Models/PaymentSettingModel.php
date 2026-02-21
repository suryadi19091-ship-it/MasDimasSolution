<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentSettingModel extends Model
{
    protected $table = 'payment_settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['setting_key', 'setting_value', 'setting_type'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get setting by key
     */
    public function getSetting(string $key)
    {
        $setting = $this->where('setting_key', $key)->first();
        if (!$setting) {
            return null;
        }

        if ($setting['setting_type'] === 'json') {
            return json_decode($setting['setting_value'], true);
        }

        return $setting['setting_value'];
    }

    /**
     * Set setting value
     */
    public function setSetting(string $key, $value, string $type = 'text')
    {
        if ($type === 'json') {
            $value = json_encode($value);
        }

        $existing = $this->where('setting_key', $key)->first();
        if ($existing) {
            return $this->update($existing['id'], [
                'setting_value' => $value,
                'setting_type' => $type,
            ]);
        }

        return $this->insert([
            'setting_key' => $key,
            'setting_value' => $value,
            'setting_type' => $type,
        ]);
    }

    /**
     * Get QRIS image path
     */
    public function getQrisImage()
    {
        return $this->getSetting('qris_image');
    }

    /**
     * Set QRIS image path
     */
    public function setQrisImage(string $path)
    {
        return $this->setSetting('qris_image', $path, 'image');
    }

    /**
     * Get bank accounts
     */
    public function getBankAccounts()
    {
        return $this->getSetting('bank_accounts') ?? [];
    }

    /**
     * Set bank accounts
     */
    public function setBankAccounts(array $accounts)
    {
        return $this->setSetting('bank_accounts', $accounts, 'json');
    }
}
