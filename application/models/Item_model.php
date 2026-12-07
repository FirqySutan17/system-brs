
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item_model extends CI_Model
{
    private $table = 'cd_item';

    /*
     * Isi head_code setelah mapping cd_code Goods Item dikonfirmasi.
     * Jangan menggunakan head_code perkiraan.
     */
    private $dropdown_map = [
        'goods_code'      => 'GC',
        'goods_kinds'     => 'GK',
        'item_class'      => 'SD05',
        'unit'            => 'UT',
        'goods_io_class'  => 'ST01'
    ];

    /**
     * Generate Item Code: ITM00001.
     */
    public function generate_item_code()
    {
        $query = $this->db->query("
            SELECT nextval('cd_item_code_seq') AS sequence_number
        ");

        $row = $query->row();

        if (!$row) {
            return FALSE;
        }

        return 'ITM' . str_pad(
            (string) $row->sequence_number,
            5,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Get item list.
     */
    public function get_item_list($filters = [])
    {
        $this->db->from($this->table);

        $this->db->where(
            "(deleted IS NULL OR deleted <> 'Y')",
            NULL,
            FALSE
        );

        if (!empty($filters['item'])) {
            $value = $this->db->escape(
                '%' . trim($filters['item']) . '%'
            );

            $this->db->where(
                "(
                    item ILIKE {$value}
                    OR COALESCE(short_name, '') ILIKE {$value}
                    OR COALESCE(full_name, '') ILIKE {$value}
                )",
                NULL,
                FALSE
            );
        }

        $this->db->order_by('item', 'ASC');

        return $this->db->get()->result();
    }

    /**
     * Get item detail.
     */
    public function get_by_item($item)
    {
        return $this->db
            ->where('item', $item)
            ->where(
                "(deleted IS NULL OR deleted <> 'Y')",
                NULL,
                FALSE
            )
            ->get($this->table)
            ->row();
    }

    /**
     * Check whether item code exists.
     */
    public function exists_item($item)
    {
        return $this->db
            ->where('item', $item)
            ->count_all_results($this->table) > 0;
    }

    /**
     * Get dropdown options from cd_code.
     */
    public function get_dropdown_codes($head_code)
    {
        if (empty($head_code)) {
            return [];
        }

        return $this->db
            ->select('code, code_name')
            ->from('cd_code')
            ->where('head_code', $head_code)
            ->where('use_yn', 'Y')
            ->where('code <>', '*')
            ->order_by('code', 'ASC')
            ->get()
            ->result();
    }

    /**
     * Get all dropdown data.
     */
    public function get_dropdowns()
    {
        $result = [];

        foreach ($this->dropdown_map as $key => $head_code) {
            $result[$key] = $this->get_dropdown_codes($head_code);
        }

        return $result;
    }

    /**
     * Insert item.
     */
    public function insert_item($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update item.
     */
    public function update_item($item, $data)
    {
        return $this->db
            ->where('item', $item)
            ->where(
                "(deleted IS NULL OR deleted <> 'Y')",
                NULL,
                FALSE
            )
            ->update($this->table, $data);
    }

    /**
     * Soft delete item.
     */
    public function delete_item($item, $user)
    {
        $data = [
            'deleted'   => 'Y',
            'mod_emp'   => substr($user, 0, 6),
            'mod_date'  => date('Ymd')
        ];

        return $this->db
            ->where('item', $item)
            ->where(
                "(deleted IS NULL OR deleted <> 'Y')",
                NULL,
                FALSE
            )
            ->update($this->table, $data);
    }
}
