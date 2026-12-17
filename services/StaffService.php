<?php
declare(strict_types=1);
require_once __DIR__ . '/../dao/StaffDAO.php';
final class StaffService
{
    public function validate(array $input, ?int $id=null): array
    {
        $d=['department_id'=>(int)($input['department_id']??0),'full_name'=>trim($input['full_name']??''),'academic_position'=>trim($input['academic_position']??''),'email'=>trim($input['email']??''),'office_location'=>trim($input['office_location']??''),'phone'=>trim($input['phone']??''),'bio'=>trim($input['bio']??'')];
        $errors=[]; foreach(['department_id','full_name','academic_position','email','office_location'] as $field) if(!$d[$field]) $errors[$field]='This field is required.';
        if($d['email'] && !filter_var($d['email'],FILTER_VALIDATE_EMAIL)) $errors['email']='Enter a valid email address.';
        if($d['email'] && (new StaffDAO())->existsEmail($d['email'],$id)) $errors['email']='This email is already in use.';
        return [$d,$errors];
    }
}
