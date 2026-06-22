<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{

    public function get_by_identity($identity)
    {
        $identity = trim((string) $identity);
        if ($identity === '') {
            return null;
        }

        return $this->db->group_start()
            ->where('email', $identity)
            ->or_where('nama', $identity)
            ->group_end()
            ->get('users')
            ->row();
    }

    public function get_by_email($email)
    {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('users', ['id_user' => $id])->row();
    }

    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        if (isset($data['password']) && $data['password']) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        $this->db->where('id_user', $id)->update('users', $data);
    }

    public function verify_password($input_password, $hash)
    {
        return password_verify($input_password, $hash);
    }

    public function touch_last_login($id)
    {
        if (!$this->db->field_exists('last_login', 'users')) {
            return false;
        }
        return $this->db->where('id_user', $id)
            ->update('users', ['last_login' => date('Y-m-d H:i:s')]);
    }

    public function get_all_with_role($role = null)
    {
        if ($role) {
            $this->db->where('role', $role);
        }
        return $this->db->get('users')->result();
    }

    public function email_exists($email, $except_id = null)
    {
        $this->db->where('email', $email);
        if (!empty($except_id)) {
            $this->db->where('id_user !=', $except_id);
        }
        return $this->db->count_all_results('users') > 0;
    }

    public function delete($id)
    {
        return $this->db->delete('users', ['id_user' => $id]);
    }
}
