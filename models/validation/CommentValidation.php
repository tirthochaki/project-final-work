<?php
class CommentValidation
{
    public function check($input)
    {
        $errors = [];
        $comment = $input["comment"] ?? "";

        if ($comment === "") {
            $errors["comment"] = "This field is required.";
        } elseif (!preg_match('/^.{2,}$/us', $comment)) {
            $errors["comment"] = "Enter at least 2 characters.";
        }

        return $errors;
    }
}
