<?php

// Vytvorene s pomocou AI (Claude).

namespace App\Models;

use App\Configuration;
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
    protected ?string $name = null;
    protected ?string $description = null;
    protected ?int $parent_id = null;

    public function getId(): ?int
    {
        return $this->id;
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
     * Returns true if only admins can add topics to this category (the category Oznamy).
     *
     * @return bool
     */
    public function isOnlyForAdmins(): bool
    {
        return $this->id == Configuration::ANNOUNCEMENTS_CATEGORY_ID;
    }

    /**
     * Returns the parent category, or null if this is a main category.
     *
     * @return Category|null
     * @throws \Exception
     */
    public function getParent(): ?Category
    {
        return Category::getOne($this->parent_id);
    }

    /**
     * Returns the list of categories from the main category down to this one (for the breadcrumb navigation).
     *
     * @return Category[]
     * @throws \Exception
     */
    public function getPath(): array
    {
        $path = [$this];
        $parent = $this->getParent();
        while ($parent != null) {
            array_unshift($path, $parent);
            $parent = $parent->getParent();
        }
        return $path;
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
