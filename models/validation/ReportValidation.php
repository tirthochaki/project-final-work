<?php
class ReportValidation
{
    public function check($input)
    {
        $errors = [];
        $reason = $input["reason"] ?? "";

        if ($reason === "") {
            $errors["reason"] = "This field is required.";
        }

        return $errors;
    }
}
