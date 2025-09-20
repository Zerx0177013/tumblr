CREATE DATABASE tumblr;

USE tumblr;

CREATE table tumblr_user(
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    mail VARCHAR(100),
    pseudo VARCHAR(100),
    directory_photo VARCHAR(100),
    description_profile VARCHAR(255)
);

CREATE TABLE tumblr_post(
    id_post INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    date_post DATETIME DEFAULT CURRENT_TIMESTAMP,
    description_post VARCHAR(500),
    content_post VARCHAR(500),
    media VARCHAR(100),
    FOREIGN KEY (id_user) REFERENCES tumblr_user(id_user)
);


CREATE TABLE tumblr_comment(
    id_comment INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    id_post INT,
    comment_content VARCHAR(500),
    FOREIGN KEY (id_user) REFERENCES tumblr_user(id_user),
    FOREIGN KEY (id_post) REFERENCES tumblr_post(id_post)
);

CREATE Table tumblr_like(
    id_user INT,
    id_post INT,
    FOREIGN KEY (id_user) REFERENCES tumblr_user(id_user),
    FOREIGN KEY (id_post) REFERENCES tumblr_post(id_post)
);
