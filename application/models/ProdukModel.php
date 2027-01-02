<?php
class ProdukModel extends CI_Model {
    private function gabung() {
        return $this->db->select('p.*, k.kategori_name')->from('produk p')->join('kategori k', 'p.kategori_id = k.kategori_id');
    }
    public function get_all() {
        return $this->gabung()->get()->result();
    }
    public function find($id)          { return $this->gabung()->where('p.produk_id', $id)->get()->row(); }
    public function kategori()         { return $this->db->order_by('kategori_name')->get('kategori')->result(); }
    public function insert($data)      { $this->db->insert('produk', $data); }
    public function update($id, $data) { $this->db->update('produk', $data, array('produk_id' => $id)); }
    public function delete($id)        { $this->db->delete('produk', array('produk_id' => $id)); }
}
