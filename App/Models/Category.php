<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Category
 * One category of the forum. The ORM maps it to the DB table `categories`.
 * A category can be inside another category (column `parent_id`), main categories have no parent (NULL).
 *
 * @package App\Models
 */
class Category extends Model
{
    protected ?int $id = null;
    protected ?string $name;
    protected ?string $description;
    protected ?int $parent_id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function setParentId(?int $parentId): void
    {
        $this->parent_id = $parentId;
    }

    /**
     * Returns the number of topics directly in this category (topics in subcategories are not counted).
     *
     * @return int
     * @throws \Exception
     */
    public function getTopicCount(): int
    {
        return Topic::getCount('`category_id` = ?', [$this->id]);
    }

    /**
     * Returns the number of replies in all topics directly in this category.
     *
     * @return int
     * @throws \Exception
     */
    public function getPostCount(): int
    {
        $topics = Topic::getAll('`category_id` = ?', [$this->id]);
        $count = 0;
        foreach ($topics as $topic) {
            $count = $count + $topic->getPostCount();
        }
        return $count;
    }
}
