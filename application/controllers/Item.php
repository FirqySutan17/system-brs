
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->load->model('Item_model');
        $this->load->helper(['url', 'form']);
    }

    /**
     * Main page.
     */
    public function index()
    {
        $data['title'] = 'Goods Item';
        $data['current_page'] = 'goods_item';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/item/list', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Generate next Item Code.
     */
    public function get_next_item_code()
    {
        if ($this->input->method(TRUE) !== 'GET') {
            return $this->json_response([
                'status'  => false,
                'message' => 'Invalid request method.'
            ], 405);
        }

        $item = $this->Item_model->generate_item_code();

        if ($item === FALSE) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Failed to generate Item Code.'
            ], 500);
        }

        return $this->json_response([
            'status' => true,
            'item'   => $item
        ]);
    }

    /**
     * Get item list.
     */
    public function get_items()
    {
        $filters = [
            'item' => trim((string) $this->input->get('item', TRUE))
        ];

        $rows = $this->Item_model->get_item_list($filters);

        return $this->json_response([
            'status' => true,
            'data'   => $rows,
            'total'  => count($rows)
        ]);
    }

    /**
     * Get item detail.
     */
    public function get_item()
    {
        $item = trim((string) $this->input->get('item', TRUE));

        if ($item === '') {
            return $this->json_response([
                'status'  => false,
                'message' => 'Item Code is required.'
            ], 422);
        }

        $row = $this->Item_model->get_by_item($item);

        if (!$row) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Item not found.'
            ], 404);
        }

        return $this->json_response([
            'status' => true,
            'data'   => $row
        ]);
    }

    /**
     * Dropdown data.
     */
    public function get_dropdowns()
    {
        return $this->json_response([
            'status' => true,
            'data'   => $this->Item_model->get_dropdowns()
        ]);
    }

    /**
     * Insert / Update.
     */
    public function save()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            return $this->json_response([
                'status'  => false,
                'message' => 'Invalid request method.'
            ], 405);
        }

        $item = strtoupper(
            trim((string) $this->input->post('item', TRUE))
        );

        $mode = trim((string) $this->input->post('mode', TRUE));

        if ($item === '') {
            return $this->json_response([
                'status'  => false,
                'message' => 'Item Code is required.'
            ], 422);
        }

        if (!preg_match('/^ITM[0-9]{5,}$/', $item) && $mode === 'insert') {
            return $this->json_response([
                'status'  => false,
                'message' => 'Invalid generated Item Code.'
            ], 422);
        }

        if (!in_array($mode, ['insert', 'update'], TRUE)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Invalid save mode.'
            ], 422);
        }

        $user = (string) $this->session->userdata('user_nm');
        $today = date('Ymd');

        $data = [
            'item'             => $item,
            'account'          => $this->post_value('account'),
            'goods'            => $this->post_value('goods'),
            'goods_kinds'      => $this->post_value('goods_kinds'),
            'item_class'       => $this->post_value('item_class'),
            'goods_type'       => $this->post_value('goods_type'),
            'grade'            => $this->post_value('grade'),
            'sex'              => $this->post_value('sex'),
            'short_name'       => $this->post_value('short_name'),
            'full_name'        => $this->post_value('full_name'),
            'sales_class'      => $this->post_value('sales_class'),
            'inout_unit'       => $this->post_value('inout_unit'),
            'packing_unit'     => $this->post_value('packing_unit'),
            'packing_qty'      => $this->post_value('packing_qty'),
            'inout_weight'     => $this->post_value('inout_weight'),
            'packing_weight'   => $this->post_value('packing_weight'),
            'inout_unit_price' => $this->post_value('inout_unit_price'),
            'barcode'          => $this->post_value('barcode'),
            'tax_code'         => $this->post_value('tax_code'),
            'cl_goods'         => $this->post_value('cl_goods'),
            'temporary'        => $this->post_value('temporary'),
            'parent'           => $this->post_value('parent')
        ];

        $numeric_fields = [
            'packing_qty',
            'inout_weight',
            'packing_weight',
            'inout_unit_price'
        ];

        foreach ($numeric_fields as $field) {
            if (
                $data[$field] !== NULL &&
                !is_numeric($data[$field])
            ) {
                return $this->json_response([
                    'status' => false,
                    'message' => ucfirst(
                        str_replace('_', ' ', $field)
                    ) . ' must be numeric.'
                ], 422);
            }
        }

        if ($mode === 'insert') {
            if ($this->Item_model->exists_item($item)) {
                return $this->json_response([
                    'status'  => false,
                    'message' => 'Item Code already exists.'
                ], 409);
            }

            $data['deleted'] = 'N';
            $data['reg_emp'] = substr($user, 0, 6);
            $data['reg_date'] = $today;

            $success = $this->Item_model->insert_item($data);
            $message = 'Goods Item created successfully.';
        } else {
            if (!$this->Item_model->get_by_item($item)) {
                return $this->json_response([
                    'status'  => false,
                    'message' => 'Item not found.'
                ], 404);
            }

            unset($data['item']);

            $data['mod_emp'] = substr($user, 0, 6);
            $data['mod_date'] = $today;

            $success = $this->Item_model->update_item($item, $data);
            $message = 'Goods Item updated successfully.';
        }

        if (!$success) {
            log_message(
                'error',
                'Goods Item save error: ' . json_encode($this->db->error())
            );

            return $this->json_response([
                'status'  => false,
                'message' => 'Failed to save Goods Item. Check application log.'
            ], 500);
        }

        return $this->json_response([
            'status'  => true,
            'message' => $message,
            'item'    => $item
        ]);
    }

    /**
     * Soft delete.
     */
    public function delete()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            return $this->json_response([
                'status'  => false,
                'message' => 'Invalid request method.'
            ], 405);
        }

        $item = trim((string) $this->input->post('item', TRUE));
        $user = (string) $this->session->userdata('user_nm');

        if ($item === '') {
            return $this->json_response([
                'status'  => false,
                'message' => 'Item Code is required.'
            ], 422);
        }

        if (!$this->Item_model->get_by_item($item)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Item not found.'
            ], 404);
        }

        $success = $this->Item_model->delete_item($item, $user);

        if (!$success) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Failed to delete Goods Item.'
            ], 500);
        }

        return $this->json_response([
            'status'  => true,
            'message' => 'Goods Item deleted successfully.'
        ]);
    }

    /**
     * POST value helper.
     */
    private function post_value($field)
    {
        $value = $this->input->post($field, TRUE);

        if ($value === NULL) {
            return NULL;
        }

        $value = trim((string) $value);

        return $value === '' ? NULL : $value;
    }

    /**
     * JSON response with refreshed CSRF token.
     */
    private function json_response($data, $http_code = 200)
    {
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        return $this->output
            ->set_status_header($http_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }
}
