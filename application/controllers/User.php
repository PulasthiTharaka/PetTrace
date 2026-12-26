<?php
defined('BASEPATH') OR exit('No direct script access allowed');
include_once (dirname(__FILE__) . "/Home.php");

class User extends Home {

    public function __construct() {
        parent::__construct();

        // Load the session library
        $this->load->library('session');
    }

    public function Profile(){
        $userDataParam = $this->input->get('userData');
        $userData = json_decode(urldecode($userDataParam), true);
        $data['userData'] = $userData;

        $user_id = isset($userData['user_id']) ? $userData['user_id'] : null;

        $this->load->model('Post_model');
        $result = $this->Post_model->get_posts_by_user_id($user_id);
        $data['userPosts'] = $this->Post_model->get_posts_by_user_id($user_id);

        $this->load->view('user_view', $data);
    }

    public function createUser(){
        $fullName = $this->input->post('fullName');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $password = $this->input->post('password');
        $confirmPassword = $this->input->post('confirmPassword');

        $this->load->model('User_model');

        if($password == $confirmPassword){

            // Handle file upload
            if (!empty($_FILES['userProPic']['name'])) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('userProPic')) {
                $uploadData = $this->upload->data();
                $userProPic = $uploadData['file_name'];

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $user = array(
                'full_name' => $fullName,
                'email' => $email,
                'mobile' => $phone,
                'role_id' => 2,
                'img_url' => $userProPic,
                'password' => $hashedPassword,
            );

            $result = $this->User_model->create_user($user);
            echo "Registration successful";

            } else {
                $error = $this->upload->display_errors();
                // Handle file upload error
                echo "Error during file upload: " . $error;
            }
        } else {
            // Handle the case when no profile picture is selected
            echo "Please select a profile picture";
        }
        }
        
    }

    public function userLogin(){
        $email = $this->input->post('email');
        $password = $this->input->post('password');
    
        $this->load->model('User_model');
        $user = $this->User_model->fetch_user($email);
    
        if ($user) {
            $user_id = $user->user_id;
            $role_id = $user->role_id;
    
            $this->load->model('Mapping_model');
            $mapping = $this->Mapping_model->fetch_mapping($user_id,$role_id);
            $storedHashedPassword = $mapping->password;
    
            if (password_verify($password, $storedHashedPassword)) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('user_id', $user_id);
    
                $response = array(
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => $user,
                );
            } else {
                $response = array(
                    'success' => false,
                    'message' => 'Passwords do not match',
                    'user' => array()
                );
            }
        } else {
            $response = array(
                'success' => false,
                'message' => 'User not found',
                'user' => array()
            );
        }
    
        // Set the correct Content-Type header for JSON
        header('Content-Type: application/json');

        //$this->user_dashboard($response);
        
        // Output the JSON-encoded user portion of the response
        echo json_encode($response);
        
    }

    public function updateData($id){
        $this->load->model('User_model');
        $userId = $id;
        $result = $this->User_model->updateUserData($userId);

        $result = json_decode(json_encode($result),true);
        $data['userData'] = $result;

        $this->load->view('update_user_view',$data);
    }

    // Updates the signed-in user's own profile. The picture and password are optional.
    public function updateUser($id){
        if ((string) $this->session->userdata('user_id') !== (string) $id) {
            return $this->profileResponse(403, 'Please sign in again to edit your profile');
        }

        $fullName = trim((string) $this->input->post('fullName'));
        $email = trim((string) $this->input->post('email'));
        $password = (string) $this->input->post('password');

        if ($fullName === '' || $email === '') {
            return $this->profileResponse(400, 'Full name and email are required');
        }

        if ($password !== (string) $this->input->post('confirmPassword')) {
            return $this->profileResponse(400, 'Passwords do not match');
        }

        $this->load->model('User_model');
        $sameEmail = $this->User_model->fetch_user($email);

        if ($sameEmail && (string) $sameEmail->user_id !== (string) $id) {
            return $this->profileResponse(400, 'This email is already in use');
        }

        $data = array(
            'full_name' => $fullName,
            'email' => $email,
            'mobile' => $this->input->post('phone'),
        );

        if (!empty($_FILES['userProPic']['name'])) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;
            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('userProPic')) {
                return $this->profileResponse(400, $this->upload->display_errors('', ''));
            }

            $data['img_url'] = $this->upload->data('file_name');
        }

        $hashedPassword = $password === '' ? null : password_hash($password, PASSWORD_DEFAULT);

        if (!$this->User_model->update_user($id, $data, $hashedPassword)) {
            return $this->profileResponse(500, 'The profile could not be saved');
        }

        return $this->profileResponse(200, 'Profile updated', $this->User_model->fetch_user($email));
    }

    private function profileResponse($status, $message, $user = null){
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'success' => $status === 200,
                'message' => $message,
                'user' => $user,
            )));
    }

    public function deleteUser($id){
        $this->load->model('User_model');
        $userId = $id;
        $result = $this->User_model->delete_user($userId);

        $this->load->view('login_view');
    }
    
}