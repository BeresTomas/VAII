<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Post
 * One reply in a forum topic. The ORM maps it to the DB table `posts`.
 * Every post belongs to one topic (column `topic_id`), one topic has many posts.
 *
 * @package App\Models
 */
class Post extends Model
{
    protected ?int $id = null;
    protected ?string $text = null;
    protected ?string $createdAt = null;
    protected ?string $author = null;
    protected ?int $topic_id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): void
    {
        $this->text = $text;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(string $author): void
    {
        $this->author = $author;
    }

    public function getTopicId(): ?int
    {
        return $this->topic_id;
    }

    public function setTopicId(int $topicId): void
    {
        $this->topic_id = $topicId;
    }

    /**
     * Returns the topic this post (reply) belongs to.
     *
     * @return Topic|null
     * @throws \Exception
     */
    public function getTopic(): ?Topic
    {
        return Topic::getOne($this->topic_id);
    }
}
