<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Topic
 * One topic (thread) of the forum. The ORM maps it to the DB table `topics`.
 *
 * @package App\Models
 */
class Topic extends Model
{
    protected ?int $id = null;
    protected ?string $title;
    protected ?string $text;
    protected ?string $createdAt;
    protected ?string $author;
    protected ?int $category_id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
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

    public function getCategoryId(): ?int
    {
        return $this->category_id;
    }

    public function setCategoryId(?int $categoryId): void
    {
        $this->category_id = $categoryId;
    }

    /**
     * Returns the category of this topic, or null if the topic is in the root of the forum.
     *
     * @return Category|null
     * @throws \Exception
     */
    public function getCategory(): ?Category
    {
        return Category::getOne($this->category_id);
    }

    /**
     * Returns the number of posts (replies) in this topic.
     *
     * @return int
     * @throws \Exception
     */
    public function getPostCount(): int
    {
        return Post::getCount('`topic_id` = ?', [$this->id]);
    }

    /**
     * Returns the newest post (reply) in this topic, or null if the topic has no posts yet.
     *
     * @return Post|null
     * @throws \Exception
     */
    public function getLastPost(): ?Post
    {
        // Zoradene od najnovsej, limit 1 = len jedna odpoved
        $posts = Post::getAll('`topic_id` = ?', [$this->id], 'createdAt DESC', 1);
        if (count($posts) == 0) {
            return null;
        }
        return $posts[0];
    }
}
