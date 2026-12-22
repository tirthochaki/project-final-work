<?php
class PostController extends Controller
{
    private function findPost($ownerOnly = false)
    {
        if (!$this->id) fail('Select a post.');
        $post = (new Post())->visiblePosts($this->id)[0] ?? null;
        if (!$post) fail('Post unavailable.');
        if ($ownerOnly && $post['user_id'] != $this->uid) fail('Only the author can change this post.');
        return $post;
    }

    public function save()
    {
        if ($this->id) $this->findPost(true);
        $form = $this->validate(new PostValidation());
        (new Post())->savePost($this->uid,$this->id,$form['category'],$form['title'],$form['description']);
        reply([], 'feed');
    }

    public function comment()
    {
        $this->findPost();
        $form = $this->validate(new CommentValidation());
        (new Comment())->addComment($this->uid,$this->id,$form['comment']);
        reply();
    }

    public function report()
    {
        $this->findPost();
        $form = $this->validate(new ReportValidation());
        (new Report())->reportPost($this->uid,$this->id,$form['reason']);
        reply();
    }

    public function complete()
    {
        $post = $this->findPost(true);
        if (!in_array($post['category'],['Help','Borrow','Giveaway'])) fail('Select a sharing post.');
        (new Post())->completePost($this->id,$this->uid);
        reply();
    }

    public function like()
    {
        $this->findPost();
        reply([], '', (new Post())->toggleLike($this->uid,$this->id));
    }
}
