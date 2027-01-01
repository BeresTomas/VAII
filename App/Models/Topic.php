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
    protected ?string $title = null;
    protected ?string $text = null;
    protected ?string $createdAt = null;
    protected ?string $author = null;
    protected ?int $category_id = null;

    public function getId(): ?int
    {
        return $this->id;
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
     * Returns the list of categories from the main category down to the category of this topic (for the breadcrumb
     * navigation). A topic in the root of the forum has an empty list.
     *
     * @return Category[]
     * @throws \Exception
     */
    public function getPath(): array
    {
        $category = $this->getCategory();
        if ($category == null) {
            return [];
        }
        return $category->getPath();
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

    /**
     * Returns the short Slovak name of the month when the topic was created (for the date tile on the Oznamy page).
     *
     * @return string
     */
    public function getMonthName(): string
    {
        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MÁJ', 'JÚN', 'JÚL', 'AUG', 'SEP', 'OKT', 'NOV', 'DEC'];
        // date('n') vrati cislo mesiaca 1-12, pole sa cisluje od 0
        $month = (int)date('n', strtotime($this->createdAt));
        return $months[$month - 1];
    }

    /**
     * Returns the beginning of the text without BBCode tags (at most 160 characters) for the Oznamy page.
     *
     * @return string
     */
    public function getExcerpt(): string
    {
        $tags = ['[b]', '[/b]', '[i]', '[/i]', '[u]', '[/u]', '[quote]', '[/quote]', '[code]', '[/code]',
            '[list]', '[/list]', '[*]', '[url]', '[/url]'];
        $text = str_replace($tags, '', $this->text);
        if (mb_strlen($text) > 160) {
            return mb_substr($text, 0, 160) . '…';
        }
        return $text;
    }
}
