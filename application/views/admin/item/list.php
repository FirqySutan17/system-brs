
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$base_url = rtrim(base_url(), '/') . '/';
$csrf_name = $this->security->get_csrf_token_name();
$csrf_hash = $this->security->get_csrf_hash();
?>

<style>
.item-page {
    padding: 20px;
    min-height: calc(100vh - 70px);
    background: #F5F8FC;
    color: #334E68;
}
.item-page * { box-sizing: border-box; }

.item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 15px;
}
.item-title h3 {
    margin: 0 0 5px;
    color: #243B53;
    font-size: 21px;
    font-weight: 700;
}
.item-title p {
    margin: 0;
    color: #8493A5;
    font-size: 12px;
}

.item-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.item-btn {
    height: 35px;
    padding: 0 11px;
    border: 1px solid #DCE5EE;
    border-radius: 7px;
    background: #FFFFFF;
    color: #334E68;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    cursor: pointer;
    transition: .2s;
}
.item-btn:hover {
    background: #F1F6FB;
    border-color: #B9CCDE;
}
.item-btn.primary {
    background: #3976AD;
    border-color: #3976AD;
    color: #FFFFFF;
}
.item-btn.primary:hover { background: #2F6596; }
.item-btn.danger {
    color: #D62828;
    border-color: #F1D5D5;
}
.item-btn:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.item-filter {
    display: grid;
    grid-template-columns: minmax(200px, 1fr);
    gap: 12px;
    padding: 13px 15px;
    margin-bottom: 14px;
    background: #FFFFFF;
    border: 1px solid #E8EEF4;
    border-radius: 10px;
}
.item-filter label,
.item-field label {
    display: block;
    margin-bottom: 5px;
    color: #52677D;
    font-size: 10px;
    font-weight: 600;
}
.item-filter input {
    width: 100%;
    height: 35px;
    padding: 7px 10px;
    border: 1px solid #DCE5EE;
    border-radius: 6px;
    font-size: 11px;
    outline: none;
}
.item-filter input:focus,
.item-field input:focus,
.item-field select:focus {
    border-color: #3976AD;
    box-shadow: 0 0 0 3px rgba(57,118,173,.08);
    outline: none;
}

.item-layout {
    display: grid;
    grid-template-columns: minmax(245px, .30fr) minmax(0, 1fr);
    gap: 14px;
    align-items: start;
}
.item-card {
    min-width: 0;
    overflow: hidden;
    background: #FFFFFF;
    border: 1px solid #E5ECF3;
    border-radius: 10px;
    box-shadow: 0 2px 7px rgba(30,60,90,.035);
}
.item-card-header {
    min-height: 51px;
    padding: 12px 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    border-bottom: 1px solid #EDF1F5;
}
.item-card-header h5 {
    margin: 0;
    color: #243B53;
    font-size: 12px;
    font-weight: 700;
}
.item-card-header small {
    color: #8493A5;
    font-size: 10px;
}
.item-list-body { padding: 11px; }
.item-list-summary {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    color: #8493A5;
    font-size: 10px;
}
.item-table-wrapper {
    max-height: 620px;
    overflow: auto;
}
.item-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 10px;
}
.item-table th {
    position: sticky;
    top: 0;
    z-index: 2;
    padding: 9px 8px;
    background: #F3F7FB;
    color: #52677D;
    text-align: left;
    border-bottom: 1px solid #E2E8F0;
}
.item-table td {
    padding: 9px 8px;
    color: #52677D;
    border-bottom: 1px solid #EDF1F5;
    cursor: pointer;
}
.item-table tr:hover { background: #F2F7FC; }
.item-table tr.active { background: #EAF2F9; }
.item-table tr.active td {
    color: #28669F;
    font-weight: 700;
}
.item-table td:first-child {
    width: 42%;
    font-weight: 600;
    white-space: nowrap;
}
.item-empty {
    padding: 30px 10px !important;
    text-align: center;
    color: #8493A5 !important;
    cursor: default !important;
}

.item-detail-body { padding: 14px; }
.item-section {
    min-width: 0;
    margin-bottom: 13px;
    padding: 12px;
    border: 1px solid #E5ECF3;
    border-radius: 8px;
    background: #FFFFFF;
}
.item-section:last-child { margin-bottom: 0; }
.item-section-title {
    display: flex;
    align-items: center;
    gap: 7px;
    padding-bottom: 8px;
    margin-bottom: 11px;
    border-bottom: 1px solid #EDF1F5;
}
.item-section-title i {
    color: #3976AD;
    font-size: 13px;
}
.item-section-title h6 {
    margin: 0;
    color: #3976AD;
    font-size: 11px;
    font-weight: 700;
}
.item-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    column-gap: 14px;
    row-gap: 11px;
}
.item-field {
    min-width: 0;
    margin: 0 !important;
}
.item-field.full { grid-column: 1 / -1; }
.item-field input,
.item-field select {
    display: block;
    width: 100%;
    min-width: 0;
    height: 35px;
    padding: 7px 9px;
    border: 1px solid #DCE5EE;
    border-radius: 6px;
    background: #FFFFFF;
    color: #334E68;
    font-size: 11px;
}
.item-field input[readonly] {
    background: #F3F6F9;
    color: #8493A5;
}
.item-field input[type="number"] { text-align: right; }

.item-radio-group {
    display: flex;
    align-items: center;
    gap: 20px;
    min-height: 35px;
    padding: 0 10px;
    border: 1px solid #DCE5EE;
    border-radius: 6px;
}
.item-radio {
    display: inline-flex !important;
    align-items: center;
    gap: 6px;
    margin: 0 !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    white-space: nowrap;
    cursor: pointer;
}
.item-radio input {
    width: 13px;
    height: 13px;
    margin: 0;
    accent-color: #3976AD;
}
.item-tax-unit {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.item-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 10px 15px;
    border-top: 1px solid #EDF1F5;
    background: #FAFCFE;
}
.item-mode {
    color: #8493A5;
    font-size: 10px;
}
.item-mode strong { color: #3976AD; }

@media(max-width: 1100px) {
    .item-layout {
        grid-template-columns: minmax(220px, .28fr) minmax(0, 1fr);
        gap: 11px;
    }
}
@media(max-width: 767px) {
    .item-page { padding: 12px; }
    .item-layout { grid-template-columns: 1fr; }
    .item-grid,
    .item-tax-unit { grid-template-columns: 1fr; }
    .item-field.full { grid-column: auto; }
    .item-toolbar { width: 100%; }
    .item-toolbar .item-btn { flex: 1; }
    .item-table-wrapper { max-height: 280px; }
}
</style>

<div class="item-page">

    <div class="item-header">
        <div class="item-title">
            <h3>Goods Item</h3>
            <p>Goods and item master data management</p>
        </div>

        <div class="item-toolbar">
            <button type="button" class="item-btn" id="btnClose">
                <i class="bi bi-x-circle"></i> Close
            </button>
            <button type="button" class="item-btn" id="btnQuery">
                <i class="bi bi-search"></i> Query
            </button>
            <button type="button" class="item-btn" id="btnNew">
                <i class="bi bi-plus-lg"></i> New
            </button>
            <button type="button" class="item-btn danger"
                    id="btnDelete" disabled>
                <i class="bi bi-trash3"></i> Delete
            </button>
            <button type="button" class="item-btn primary" id="btnSave">
                <i class="bi bi-check-lg"></i> Save
            </button>
            <button type="button" class="item-btn" id="btnPrint">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <div class="item-filter">
        <div>
            <label>Item</label>
            <input type="text" id="filterItem"
                   placeholder="Search item code or name">
        </div>
    </div>

    <div class="item-layout">

        <!-- ITEM LIST -->
        <div class="item-card">
            <div class="item-card-header">
                <h5><i class="bi bi-list-ul me-2"></i>Item List</h5>
                <small id="itemTotal">0 items</small>
            </div>

            <div class="item-list-body">
                <div class="item-list-summary">
                    <span>Available Items</span>
                    <span id="listCount">0 records</span>
                </div>

                <div class="item-table-wrapper">
                    <table class="item-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                            </tr>
                        </thead>
                        <tbody id="itemListBody">
                            <tr>
                                <td colspan="2" class="item-empty">
                                    Click Query to load items.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ITEM DETAIL -->
        <div class="item-card">
            <div class="item-card-header">
                <div>
                    <h5>Item Detail</h5>
                    <small>Item information and classification</small>
                </div>
                <span class="badge bg-light text-primary"
                      id="formStatus">New Record</span>
            </div>

            <form id="itemForm" autocomplete="off">
                <div class="item-detail-body">

                    <!-- BASIC -->
                    <div class="item-section">
                        <div class="item-section-title">
                            <i class="bi bi-info-circle"></i>
                            <h6>Basic</h6>
                        </div>

                        <div class="item-grid">
                            <div class="item-field">
                                <label>Item Code <span style="color:#D62828">*</span></label>
                                <input type="text" name="item" id="item"
                                       maxlength="10" readonly required>
                            </div>

                            <div class="item-field">
                                <label>Short Name</label>
                                <input type="text" name="short_name"
                                       id="short_name" maxlength="40">
                            </div>

                            <div class="item-field full">
                                <label>Full Name</label>
                                <input type="text" name="full_name"
                                       id="full_name" maxlength="80">
                            </div>
                        </div>
                    </div>

                    <!-- STRUCTURE -->
                    <div class="item-section">
                        <div class="item-section-title">
                            <i class="bi bi-diagram-3"></i>
                            <h6>Structure</h6>
                        </div>

                        <div class="item-grid">
                            <div class="item-field">
                                <label>Goods Code</label>
                                <select name="goods" id="goods">
                                    <option value="">Select Goods</option>
                                </select>
                            </div>

                            <div class="item-field">
                                <label>Item Class</label>
                                <select name="item_class" id="item_class">
                                    <option value="">Select Item Class</option>
                                </select>
                            </div>

                            <div class="item-field">
                                <label>Sex</label>
                                <select name="sex" id="sex">
                                    <option value="">Select Sex</option>
                                </select>
                            </div>

                            <div class="item-field">
                                <label>Item Type</label>
                                <select name="goods_type" id="goods_type">
                                    <option value="">Select Item Type</option>
                                </select>
                            </div>

                            <div class="item-field">
                                <label>Grade</label>
                                <select name="grade" id="grade">
                                    <option value="">Select Grade</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- CLASSIFICATION -->
                    <div class="item-section">
                        <div class="item-section-title">
                            <i class="bi bi-tags"></i>
                            <h6>Classification</h6>
                        </div>

                        <div class="item-grid">
                            <div class="item-field full">
                                <label>Goods Kinds</label>
                                <select name="goods_kinds" id="goods_kinds">
                                    <option value="">Select Goods Kinds</option>
                                </select>
                            </div>

                            <div class="item-field">
                                <label>Closing Goods</label>
                                <input type="text" name="cl_goods"
                                       id="cl_goods" maxlength="20">
                            </div>

                            <div class="item-field">
                                <label>Account</label>
                                <input type="text" name="account"
                                       id="account" maxlength="10">
                            </div>

                            <div class="item-field">
                                <label>Temporary</label>
                                <input type="text" name="temporary"
                                       id="temporary" maxlength="20">
                            </div>

                            <div class="item-field">
                                <label>Sales Class</label>
                                <input type="text" name="sales_class"
                                       id="sales_class" maxlength="2">
                            </div>

                            <div class="item-field full">
                                <label>Parent Item</label>
                                <input type="text" name="parent"
                                       id="parent" maxlength="10">
                            </div>
                        </div>
                    </div>

                    <!-- TAX AND UNIT -->
                    <div class="item-tax-unit">

                        <div class="item-section">
                            <div class="item-section-title">
                                <i class="bi bi-receipt"></i>
                                <h6>Tax</h6>
                            </div>

                            <div class="item-field">
                                <label>Tax Code</label>
                                <select name="tax_code" id="tax_code">
                                    <option value="">Select Tax Code</option>
                                </select>
                            </div>

                            <div class="item-field" style="margin-top:13px !important;">
                                <label>Deleted</label>
                                <div class="item-radio-group">
                                    <label class="item-radio">
                                        <input type="radio" name="deleted_display"
                                               value="Y" disabled>
                                        Yes
                                    </label>
                                    <label class="item-radio">
                                        <input type="radio" name="deleted_display"
                                               value="N" checked disabled>
                                        No
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="item-section">
                            <div class="item-section-title">
                                <i class="bi bi-box-seam"></i>
                                <h6>Unit</h6>
                            </div>

                            <div class="item-field">
                                <label>Unit Price</label>
                                <input type="number" name="inout_unit_price"
                                       id="inout_unit_price" step="0.001">
                            </div>

                            <div class="item-field" style="margin-top:12px !important;">
                                <label>In/Out Unit</label>
                                <select name="inout_unit" id="inout_unit">
                                    <option value="">Select Unit</option>
                                </select>
                            </div>

                            <div class="item-field" style="margin-top:12px !important;">
                                <label>Packing Quantity</label>
                                <input type="number" name="packing_qty"
                                       id="packing_qty" step="0.001">
                            </div>

                            <div class="item-field" style="margin-top:12px !important;">
                                <label>Packing Unit</label>
                                <select name="packing_unit" id="packing_unit">
                                    <option value="">Select Unit</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- ADDITIONAL UNIT DATA -->
                    <div class="item-section">
                        <div class="item-section-title">
                            <i class="bi bi-rulers"></i>
                            <h6>Additional Unit Information</h6>
                        </div>

                        <div class="item-grid">
                            <div class="item-field">
                                <label>In/Out Weight</label>
                                <input type="number" name="inout_weight"
                                       id="inout_weight" step="0.001">
                            </div>

                            <div class="item-field">
                                <label>Packing Weight</label>
                                <input type="number" name="packing_weight"
                                       id="packing_weight" step="0.001">
                            </div>

                            <div class="item-field full">
                                <label>Barcode</label>
                                <input type="text" name="barcode"
                                       id="barcode" maxlength="20">
                            </div>
                        </div>
                    </div>

                    <!-- AUDIT -->
                    <div class="item-section" id="auditSection"
                         style="display:none;">
                        <div class="item-section-title">
                            <i class="bi bi-clock-history"></i>
                            <h6>Audit Information</h6>
                        </div>
                        <div id="auditInformation"
                             style="font-size:10px;color:#8493A5;line-height:1.8;"></div>
                    </div>

                </div>

                <div class="item-footer">
                    <div class="item-mode">
                        Current Mode: <strong id="currentMode">New Record</strong>
                    </div>
                    <small style="color:#8493A5;font-size:10px;">
                        <span style="color:#D62828">*</span> Required field
                    </small>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    const BASE_URL = <?= json_encode($base_url) ?>;
    const CSRF_NAME = <?= json_encode($csrf_name) ?>;
    let csrfHash = <?= json_encode($csrf_hash) ?>;

    const URLS = {
        list: BASE_URL + 'item/get_items',
        detail: BASE_URL + 'item/get_item',
        dropdowns: BASE_URL + 'item/get_dropdowns',
        nextCode: BASE_URL + 'item/get_next_item_code',
        save: BASE_URL + 'item/save',
        delete: BASE_URL + 'item/delete'
    };

    const $ = id => document.getElementById(id);
    const form = $('itemForm');
    const listBody = $('itemListBody');

    let currentMode = 'insert';
    let selectedItem = null;
    let itemData = [];

    const dropdownFields = {
        goods: 'Select Goods',
        goods_kinds: 'Select Goods Kinds',
        item_class: 'Select Item Class',
        goods_type: 'Select Item Type',
        sex: 'Select Sex',
        grade: 'Select Grade',
        inout_unit: 'Select Unit',
        packing_unit: 'Select Unit',
        tax_code: 'Select Tax Code'
    };

    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showMessage(type, message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type,
                text: message,
                confirmButtonColor: '#3976AD'
            });
        } else {
            alert(message);
        }
    }

    function confirmAction(title, message) {
        if (typeof Swal !== 'undefined') {
            return Swal.fire({
                icon: 'warning',
                title: title,
                text: message,
                showCancelButton: true,
                confirmButtonText: 'Yes, continue',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#D62828'
            }).then(result => result.isConfirmed);
        }

        return Promise.resolve(confirm(message));
    }

    async function request(url, options) {
        const response = await fetch(url, {
            ...(options || {}),
            credentials: 'same-origin'
        });

        const responseText = await response.text();
        let result;

        try {
            result = JSON.parse(responseText);
        } catch (error) {
            console.error('Invalid JSON response:', responseText);
            throw new Error(
                'Invalid server response. HTTP ' + response.status
            );
        }

        if (result.csrf_hash) {
            csrfHash = result.csrf_hash;
        }

        if (!response.ok || result.status === false) {
            throw new Error(result.message || 'Request failed.');
        }

        return result;
    }

    async function postRequest(url, data) {
        const formData = new FormData();

        Object.keys(data).forEach(key => {
            formData.append(key, data[key] == null ? '' : data[key]);
        });

        if (CSRF_NAME) {
            formData.append(CSRF_NAME, csrfHash);
        }

        return request(url, {
            method: 'POST',
            body: formData
        });
    }

    function setLoading(button, loading) {
        if (loading) {
            button.dataset.originalHtml = button.innerHTML;
            button.disabled = true;
            button.innerHTML =
                '<i class="bi bi-arrow-repeat"></i> Processing...';
        } else {
            button.disabled = false;
            button.innerHTML = button.dataset.originalHtml || button.innerHTML;
        }
    }

    function setMode(mode) {
        currentMode = mode;

        $('currentMode').textContent =
            mode === 'insert' ? 'New Record' : 'Edit Record';

        $('formStatus').textContent =
            mode === 'insert' ? 'New Record' : 'Editing';

        $('btnDelete').disabled =
            mode === 'insert' || !selectedItem;

        $('item').readOnly = true;
    }

    function setSelectOptions(element, items, placeholder, selectedValue) {
        const selected = selectedValue == null
            ? ''
            : String(selectedValue);

        let html = '<option value="">' +
            escapeHtml(placeholder) + '</option>';

        (items || []).forEach(item => {
            const value = String(item.code);
            const label = String(item.code_name || item.code);

            html += '<option value="' + escapeHtml(value) + '"' +
                (value === selected ? ' selected' : '') +
                '>' + escapeHtml(value + ' - ' + label) + '</option>';
        });

        if (
            selected !== '' &&
            !(items || []).some(item => String(item.code) === selected)
        ) {
            html += '<option value="' + escapeHtml(selected) +
                '" selected>' + escapeHtml(selected) +
                ' (inactive / unavailable)</option>';
        }

        element.innerHTML = html;
    }

    async function loadDropdowns() {
        const result = await request(URLS.dropdowns);
        const data = result.data || {};

        Object.keys(dropdownFields).forEach(field => {
            setSelectOptions(
                $(field),
                data[field] || [],
                dropdownFields[field]
            );
        });
    }

    async function loadNextItemCode() {
        $('item').value = 'Generating...';

        try {
            const result = await request(URLS.nextCode);
            $('item').value = result.item;
        } catch (error) {
            $('item').value = '';
            showMessage('error', error.message);
        }
    }

    async function loadItems() {
        listBody.innerHTML =
            '<tr><td colspan="2" class="item-empty">Loading items...</td></tr>';

        const params = new URLSearchParams({
            item: $('filterItem').value.trim()
        });

        try {
            const result = await request(
                URLS.list + '?' + params.toString()
            );

            itemData = result.data || [];
            renderItemList(itemData);
        } catch (error) {
            listBody.innerHTML =
                '<tr><td colspan="2" class="item-empty">Unable to load items.</td></tr>';

            showMessage('error', error.message);
        }
    }

    function renderItemList(items) {
        $('itemTotal').textContent = items.length + ' items';
        $('listCount').textContent = items.length + ' records';

        if (!items.length) {
            listBody.innerHTML =
                '<tr><td colspan="2" class="item-empty">No item found.</td></tr>';
            return;
        }

        let html = '';

        items.forEach(item => {
            const active =
                selectedItem === item.item ? 'active' : '';

            html += `
                <tr class="${active}"
                    data-item="${escapeHtml(item.item)}">
                    <td>${escapeHtml(item.item)}</td>
                    <td>${escapeHtml(item.short_name || item.full_name || '-')}</td>
                </tr>
            `;
        });

        listBody.innerHTML = html;
    }

    function clearForm() {
        form.reset();
        selectedItem = null;

        $('auditSection').style.display = 'none';
        $('auditInformation').innerHTML = '';

        document.querySelectorAll(
            'input[name="deleted_display"]'
        ).forEach(radio => {
            radio.checked = radio.value === 'N';
        });

        Object.keys(dropdownFields).forEach(field => {
            setSelectOptions(
                $(field),
                window.itemDropdownData[field] || [],
                dropdownFields[field]
            );
        });

        setMode('insert');
        renderItemList(itemData);
        loadNextItemCode();
    }

    function fillForm(data) {
        form.reset();

        const fields = [
            'item',
            'account',
            'goods',
            'goods_kinds',
            'item_class',
            'goods_type',
            'grade',
            'sex',
            'short_name',
            'full_name',
            'sales_class',
            'inout_unit',
            'packing_unit',
            'packing_qty',
            'inout_weight',
            'packing_weight',
            'inout_unit_price',
            'barcode',
            'tax_code',
            'cl_goods',
            'temporary',
            'parent'
        ];

        fields.forEach(field => {
            if ($(field)) {
                $(field).value =
                    data[field] == null ? '' : data[field];
            }
        });

        Object.keys(dropdownFields).forEach(field => {
            setSelectOptions(
                $(field),
                window.itemDropdownData[field] || [],
                dropdownFields[field],
                data[field]
            );
        });

        document.querySelectorAll(
            'input[name="deleted_display"]'
        ).forEach(radio => {
            radio.checked = radio.value === (data.deleted || 'N');
        });

        const audit = [];

        if (data.reg_emp || data.reg_date) {
            audit.push(
                'Created by: ' + escapeHtml(data.reg_emp || '-') +
                ' | Date: ' + escapeHtml(data.reg_date || '-')
            );
        }

        if (data.mod_emp || data.mod_date) {
            audit.push(
                'Updated by: ' + escapeHtml(data.mod_emp || '-') +
                ' | Date: ' + escapeHtml(data.mod_date || '-')
            );
        }

        $('auditInformation').innerHTML = audit.join('<br>');
        $('auditSection').style.display =
            audit.length ? 'block' : 'none';
    }

    async function loadItemDetail(item) {
        try {
            const result = await request(
                URLS.detail + '?item=' + encodeURIComponent(item)
            );

            selectedItem = item;
            fillForm(result.data);
            setMode('update');
            renderItemList(itemData);
        } catch (error) {
            showMessage('error', error.message);
        }
    }

    function getFormData() {
        const data = {};

        new FormData(form).forEach((value, key) => {
            data[key] = value;
        });

        data.mode = currentMode;
        return data;
    }

    async function saveItem() {
        if (!form.reportValidity()) return;

        if (!$('item').value) {
            showMessage('warning', 'Item Code has not been generated.');
            return;
        }

        const button = $('btnSave');
        setLoading(button, true);

        try {
            const result = await postRequest(URLS.save, getFormData());

            selectedItem = result.item;

            await loadItems();
            await loadItemDetail(result.item);

            showMessage('success', result.message);
        } catch (error) {
            showMessage('error', error.message);
        } finally {
            setLoading(button, false);
        }
    }

    async function deleteItem() {
        if (!selectedItem) return;

        const confirmed = await confirmAction(
            'Delete Goods Item?',
            'Item ' + selectedItem + ' will be marked as deleted.'
        );

        if (!confirmed) return;

        const button = $('btnDelete');
        setLoading(button, true);

        try {
            const result = await postRequest(URLS.delete, {
                item: selectedItem
            });

            clearForm();
            await loadItems();

            showMessage('success', result.message);
        } catch (error) {
            showMessage('error', error.message);
        } finally {
            setLoading(button, false);
        }
    }

    $('btnQuery').addEventListener('click', loadItems);
    $('btnNew').addEventListener('click', clearForm);
    $('btnSave').addEventListener('click', saveItem);
    $('btnDelete').addEventListener('click', deleteItem);

    $('btnClose').addEventListener('click', function () {
        window.location.href = BASE_URL + 'dashboard';
    });

    $('btnPrint').addEventListener('click', function () {
        window.print();
    });

    listBody.addEventListener('click', function (event) {
        const row = event.target.closest('tr[data-item]');
        if (row) loadItemDetail(row.dataset.item);
    });

    $('filterItem').addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            loadItems();
        }
    });

    window.itemDropdownData = {};

    async function initialize() {
        try {
            const result = await request(URLS.dropdowns);
            window.itemDropdownData = result.data || {};

            Object.keys(dropdownFields).forEach(field => {
                setSelectOptions(
                    $(field),
                    window.itemDropdownData[field] || [],
                    dropdownFields[field]
                );
            });

            setMode('insert');
            await loadNextItemCode();
            await loadItems();
        } catch (error) {
            console.error(error);
            showMessage('error', error.message);
        }
    }

    initialize();
})();
</script>
