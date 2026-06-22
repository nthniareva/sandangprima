<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model
{

  public function get_by_user($id_user)
  {
    return $this->db->get_where('admin', ['id_user' => $id_user])->row();
  }

  public function upsert_by_user($id_user, $data)
  {
    $existing = $this->get_by_user($id_user);
    if ($existing) {
      return $this->db->where('id_user', $id_user)->update('admin', $data);
    }

    $data['id_user'] = $id_user;
    return $this->db->insert('admin', $data);
  }
}
