SET NAMES utf8mb4;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`
(
    `id`        int(11)      NOT NULL AUTO_INCREMENT,
    `login`     varchar(30)  NOT NULL,
    `password`  varchar(255) NOT NULL,
    `role`      varchar(20)  NOT NULL,
    `createdAt` datetime     NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_login_unique` (`login`)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4;

INSERT INTO `users` (`id`, `login`, `password`, `role`, `createdAt`)
VALUES (1, 'Admin', '$2y$12$X6jQYfeOxQU2lnqECQjxAOPaDkUJq9tNtwuPSkUImgsD7hWpIe23q', 'admin', '2026-09-01 10:00:00'),
       (2, 'Anka', '$2y$12$4VT6vY4eiI1CUZu0kYuwb.0J8xlCfMCDXqedmXg.vSBUSdl9PN8Iu', 'moderator', '2026-09-03 18:20:00'),
       (3, 'Jožo', '$2y$12$t5fks0FFsMJJ3sccphaUGe7naaa.c6qxM8lEkIm3dxBECJiEvunRi', 'user', '2026-09-10 20:05:00'),
       (4, 'Fero', '$2y$12$x8nRO7FozZpkgerIKLbKb.2bWWdiRAAckOrnVlrYfvXVAmdSTIJJ2', 'user', '2026-09-14 07:45:00');
