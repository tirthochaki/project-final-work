<?php
class Comment
{
    public function addComment($uid,$id,$text) {
        runSQL("INSERT INTO comments(user_id,post_id,body) VALUES(?,?,?)",[$uid,$id,$text]);
    }
}
