<?php
class KategoriModel extends CI_Model {
    public function get_all() {
        return $this->db->select('k.*, COUNT(p.produk_id) AS jumlah_produk')
            ->from('kategori k')
            ->join('produk p', 'p.kategori_id = k.kategori_id', 'left')
            ->group_by('k.kategori_id')->get()->result();
    }
    public function find($id)          { return $this->db->get_where('kategori', array('kategori_id' => $id))->row(); }
    public function insert($data)      { $this->db->insert('kategori', $data); }
    public function update($id, $data) { $this->db->update('kategori', $data, array('kategori_id' => $id)); }
    public function delete($id)        { $this->db->delete('kategori', array('kategori_id' => $id)); }
    public function jumlah_produk($id) { return $this->db->where('kategori_id', $id)->count_all_results('produk'); }
}