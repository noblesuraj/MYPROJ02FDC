
<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

 
class block_training_edit_form extends block_edit_form {
 
    protected function specific_definition($mform) {
          $this->title = get_string('training', 'block_training');
        // Section header title according to language file.
        $mform->addElement('header', 'config_header', get_string('blocksettings', 'block'));
        $mform->addElement('text', 'config_title', get_string('configtitle', 'block_training'));
        $mform->setType('config_title', PARAM_TEXT);
    }
}