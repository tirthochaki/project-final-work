<?php
class Post
{
    public function visiblePosts($id = null, $term = "") {
        $sql = "SELECT p.*, u.name AS author,
                (SELECT COUNT(*) FROM post_likes WHERE post_id=p.id) AS likes,
                (SELECT COUNT(*) FROM comments WHERE post_id=p.id) AS commentCount
                FROM posts p JOIN users u ON u.id=p.user_id
                WHERE NOT EXISTS (SELECT 1 FROM reports WHERE post_id=p.id AND status='Hidden')";
        if ($id) return rows($sql." AND p.id=?",[$id]);
        if ($term !== '') {
            $sql .= " AND LOCATE(?, CONCAT_WS(' ',p.title,p.body,p.category)) > 0";
            return rows($sql." ORDER BY p.id DESC",[$term]);
        }
        return rows($sql." ORDER BY p.id DESC");
    }

    public function loadPosts(&$data,$uid,$page,$selectedId,$term) {
        $data['posts'] = $this->search($term);
        foreach ($data['posts'] as &$post) {
            $post['owner'] = $post['user_id'] == $uid;
            if ($page === 'post' && $post['id'] == $selectedId) {
                $post['comments'] = array_column(rows("SELECT CONCAT(u.name, ': ', c.body) AS line
                    FROM comments c JOIN users u ON u.id=c.user_id WHERE post_id=? ORDER BY c.id",[$post['id']]),'line');
            }
        }
        $data['likedPosts'] = array_column(rows("SELECT post_id FROM post_likes WHERE user_id=?",[$uid]),'post_id');
    }

    public function savePost($uid,$id,$category,$title,$body) {
        if ($id) {
            runSQL("UPDATE posts SET category=?,title=?,body=? WHERE id=? AND user_id=?",[$category,$title,$body,$id,$uid]);
        } else {
            runSQL("INSERT INTO posts(category,title,body,user_id) VALUES(?,?,?,?)",[$category,$title,$body,$uid]);
        }
    }

    public function completePost($id,$uid) {
        runSQL("UPDATE posts SET state='Completed' WHERE id=? AND user_id=?",[$id,$uid]);
    }

    public function search($term) {
        return $this->visiblePosts(null, trim($term));
    }

    public function toggleLike($uid,$id)
    {
        $existing = firstRow("SELECT user_id FROM post_likes WHERE user_id=? AND post_id=?",[$uid,$id]);
        if ($existing) {
            runSQL("DELETE FROM post_likes WHERE user_id=? AND post_id=?",[$uid,$id]);
        } else {
            runSQL("INSERT INTO post_likes(user_id,post_id) VALUES(?,?)",[$uid,$id]);
        }
        $row = firstRow("SELECT COUNT(*) AS total FROM post_likes WHERE post_id=?",[$id]);
        return ['active'=>!$existing, 'count'=>$row['total']];
    }
}
