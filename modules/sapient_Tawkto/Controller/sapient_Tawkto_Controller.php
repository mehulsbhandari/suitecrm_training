<?php
class sapient_Tawkto_Controller
{
    public static function getJsonData($tawktoJson)
    {
        $tawktoJsonDecode = json_decode($tawktoJson);
        if ($tawktoJsonDecode->event == 'chat:start') {
            self::createContact($tawktoJsonDecode);
        }
        if ($tawktoJsonDecode->event == 'ticket:create') {
            self::createTicket($tawktoJsonDecode);
        }
        if ($tawktoJsonDecode->event == 'chat:transcript_created') {
            self::createTranscript($tawktoJsonDecode);
        }
    }

    public static function findContact($contactEmail)
    {
        $ea = new SugarEmailAddress();
        $beans = $ea->getBeansByEmailAddress($contactEmail);
        foreach ($beans as $emailBean) {
            if (($emailBean->module_name === 'Contacts') && !empty($emailBean->id)) {
                return json_encode([
                    'module_name' => $emailBean->module_name,
                    'record_id'   => $emailBean->id
                ]);
            }
        }
    }

    public static function createContact($tawktoJsonDecode)
    {
        $Contactdetails = json_decode(self::findContact($tawktoJsonDecode->visitor->email));

        $names = explode(" ", trim($tawktoJsonDecode->visitor->name), 2);
        $firstName = $names[0];
        $lastName  = isset($names[1]) ? $names[1] : $names[0];

        if (empty($Contactdetails)) {

            $contactcreate  = BeanFactory::newBean('Contacts');
            $contactcreate->first_name = $firstName;
            $contactcreate->last_name  = $lastName;
            $contactcreate->email1     = $tawktoJsonDecode->visitor->email;
            $contactcreate->primary_address_country = $tawktoJsonDecode->visitor->country;

            $contactcreate->description = "--- Tawk.to Chat Started ---\n" . $tawktoJsonDecode->message->text;

            $contactcreate->update_date_modified  = false;
            $contactcreate->update_date_entered   = false;
            $contactcreate->update_modified_by    = false;
            $contactcreate->set_created_by    = false;

            if (!empty(self::getTawktoConfigVariable('sapient_Tawkto_selected_user'))) {
                $uid = self::getTawktoConfigVariable('sapient_Tawkto_selected_user');
                $contactcreate->assigned_user_id = $uid;
                $contactcreate->modified_user_id = $uid;
                $contactcreate->created_by       = $uid;
            } else {
                $contactcreate->assigned_user_id = '1';
                $contactcreate->modified_user_id = '1';
                $contactcreate->created_by       = '1';
            }

            $contactcreate->ss_tawkto_chatid = $tawktoJsonDecode->chatId;

            $contactcreateID = $contactcreate->save();
            $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > Contact Created - $contactcreateID");

        } else {

            if (!empty($Contactdetails->record_id)) {
                $contactcreate = BeanFactory::getBean('Contacts', $Contactdetails->record_id);

                $existingDesc = $contactcreate->description;
                $newMessage = "\n\n--- Tawk.to Chat Update ---\n";
                $newMessage .= $tawktoJsonDecode->message->text;

                $contactcreate->description = $existingDesc . $newMessage;
                $contactcreate->ss_tawkto_chatid = $tawktoJsonDecode->chatId;

                $contactcreateID = $contactcreate->save();
                $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > Contact Updated - $contactcreateID");
            }
        }
    }

    public static function createTicket($tawktoJsonDecode)
    {
        $Contactdetails = json_decode(self::findContact($tawktoJsonDecode->requester->email));
        $casecreate  = BeanFactory::newBean('Cases');
        $casecreate->priority = 'P3';
        $casecreate->state    = 'Open';
        $casecreate->status   = 'Open_New';
        $casecreate->name     = !empty($tawktoJsonDecode->ticket->subject)
            ? "Tawk.to: ".$tawktoJsonDecode->ticket->subject
            : "Tawk.to Ticket (no subject)";
        $casecreate->description = $tawktoJsonDecode->ticket->message;

        $casecreate->update_date_modified  = false;
        $casecreate->update_date_entered   = false;
        $casecreate->update_modified_by    = false;
        $casecreate->set_created_by    = false;

        if (!empty(self::getTawktoConfigVariable('sapient_Tawkto_selected_user'))) {
            $uid = self::getTawktoConfigVariable('sapient_Tawkto_selected_user');
            $casecreate->assigned_user_id = $uid;
            $casecreate->modified_user_id = $uid;
            $casecreate->created_by       = $uid;
        } else {
            $casecreate->assigned_user_id = '1';
            $casecreate->modified_user_id = '1';
            $casecreate->created_by       = '1';
        }

        $casecreateID = $casecreate->save();
        $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > Ticket Created - ".$casecreateID);

        if (!empty($Contactdetails)) {
            $addRelationships = BeanFactory::getBean("Cases", $casecreateID);
            $addRelationships->load_relationship('contacts');
            $addRelationships->contacts->add($Contactdetails->record_id);
            $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > Cases - Contact Relationship Added : $casecreateID - $Contactdetails->record_id");
        }

        if (!empty($casecreateID)) {
            $alert = BeanFactory::newBean('Alerts');
            $alert->name = "Tawk.to Ticket: ".$tawktoJsonDecode->ticket->subject;
            $alert->description = "New Tawk.to ticket created: ".$tawktoJsonDecode->ticket->subject;
            $alert->url_redirect = "index.php?module=Cases&action=DetailView&record=".$casecreateID;
            $alert->target_module = "Cases";

            $alert->update_date_modified  = false;
            $alert->update_date_entered   = false;
            $alert->update_modified_by    = false;
            $alert->set_created_by    = false;

            if (!empty(self::getTawktoConfigVariable('sapient_Tawkto_selected_user'))) {
                $uid = self::getTawktoConfigVariable('sapient_Tawkto_selected_user');
                $alert->assigned_user_id = $uid;
                $alert->modified_user_id = $uid;
                $alert->created_by       = $uid;
            } else {
                $alert->assigned_user_id = '1';
                $alert->modified_user_id = '1';
                $alert->created_by       = '1';
            }

            $alert->type = 'info';
            $alert->is_read = 0;
            $alert->save();
        }
    }

    public static function createTranscript($tawktoJsonDecode)
    {
        global $db;
        $chatId = $tawktoJsonDecode->chat->id;
        $query = "SELECT id FROM contacts WHERE deleted=0 AND ss_tawkto_chatid = '".$db->quote($chatId)."' LIMIT 1";
        $result = $db->query($query);
        $contactId = null;
        if ($row = $db->fetchByAssoc($result)) {
            $contactId = $row['id'];
        }

        $transcriptText = "Tawk.to Chat Transcript\n";
        foreach ($tawktoJsonDecode->chat->messages as $msg) {
            $sender = isset($msg->sender->n) 
                ? $msg->sender->n 
                : ($msg->sender->t == 'v' ? 'Visitor' : 'Agent');

            $transcriptText .= $sender . ": " . $msg->msg . "\n";
        }
        
        $note = BeanFactory::newBean('Notes');
        $note->name        = "Tawk.to Chat Transcript";
        $note->description = $transcriptText;

        if (!empty(self::getTawktoConfigVariable('sapient_Tawkto_selected_user'))) {
            $uid = self::getTawktoConfigVariable('sapient_Tawkto_selected_user');
            $note->assigned_user_id = $uid;
            $note->modified_user_id = $uid;
            $note->created_by       = $uid;
        } else {
            $note->assigned_user_id = '1';
            $note->modified_user_id = '1';
            $note->created_by       = '1';
        }

        if (!empty($contactId)) {
            $note->parent_type = "Contacts";
            $note->parent_id   = $contactId;
        }

        $noteID = $note->save();

        if (!empty($contactId) && !empty($noteID)) {
            $noterelate = BeanFactory::getBean('Contacts',$contactId);
            $noterelate->load_relationship('notes');
            $noterelate->notes->add($noteID);
            $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > Transcript linked: Note=$noteID Contact=$contactId");
        } else {
            $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > Transcript saved without Contact: Note=$noteID");
        }

        $GLOBALS['log']->fatal("Sapient Softwares - Tawkto Integration > Transcript Saved - ".$note->id." (chatId: $chatId)");
    }

    public static function getTawktoConfigVariable($key)
    {
        $administration = BeanFactory::newBean('Administration');
        $retrieveSettings = $administration->retrieveSettings('sapient_Tawkto');
        return trim($retrieveSettings->settings[$key]);
    }
}