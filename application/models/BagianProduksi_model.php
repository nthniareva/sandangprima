<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BagianProduksi_model extends CI_Model
{

  public function get_by_user($id_user)
  {
    return $this->db->get_where('bagian_produksi', ['id_user' => $id_user])->row();
  }

  public function upsert_by_user($id_user, $data)
  {
    $existing = $this->get_by_user($id_user);
    if ($existing) {
      return $this->db->where('id_user', $id_user)->update('bagian_produksi', $data);
    }

    $data['id_user'] = $id_user;
    return $this->db->insert('bagian_produksi', $data);
  }
}
