# LearnHub - Project Report
**Student:** [YOUR NAME] | **Grade 3 Web Programming | Project B: Student Learning Hub**

## 1. Project Idea
LearnHub is a small learning website where a teacher publishes short lessons (Math, Science, Programming) and students read them. The homepage shows lessons from the database, and a local Teacher's Desk lets the teacher manage the content. The site is built with PHP, MySQL (PDO) and Bootstrap 5.

## 2. Main Features
- **Homepage:** shows published lessons only, with a subjects box that counts lessons per category.
- **Lesson page:** shows the full lesson with its category and date; a wrong id shows a "Lesson not found" alert.
- **Dashboard:** shows total categories, total posts, published posts and draft posts.
- **Categories:** a form to add a category and a table that lists all categories.
- **Add post:** a form with title, content, category and status (published or draft).
- **Edit post:** the form is filled with the current values, and Save updates the lesson.
- **All posts and Delete:** a table of all posts with Edit and Delete buttons; Delete asks for confirmation in a Bootstrap modal.
- **Safety:** prepared statements, htmlspecialchars, and empty-field validation with alerts.
- **Responsive:** Bootstrap grid, collapsing navbar and responsive tables.

## 3. Database (learnhub_db)
| Table | Columns |
|---|---|
| categories | id (PK), name, description |
| posts | id (PK), title, content, category_id (FK), status (published/draft), created_at |

**Relationship:** one category has many posts (one-to-many). `posts.category_id` is a foreign key to `categories.id`.

## 4. Testing
| Test | Expected result | Result |
|---|---|---|
| Open the homepage | Published lessons show as rows; the draft lesson is hidden | [ ] Pass [ ] Fail |
| Check the Subjects box | Each category shows the right number of published lessons | [ ] Pass [ ] Fail |
| Click "Start lesson →" | The full lesson opens with its category and date | [ ] Pass [ ] Fail |
| Open post.php?id=999 | A "Lesson not found" alert appears | [ ] Pass [ ] Fail |
| Add a category with empty fields | A red alert appears and nothing is saved | [ ] Pass [ ] Fail |
| Add a valid category | The new category appears in the table | [ ] Pass [ ] Fail |
| Add a valid post | It redirects to All Posts and the new post is listed | [ ] Pass [ ] Fail |
| Edit a post (change the title) and Save | It redirects to All Posts and the new title is shown | [ ] Pass [ ] Fail |
| Change a post to Draft | It disappears from the homepage and shows an amber badge | [ ] Pass [ ] Fail |
| Click Delete, then confirm in the modal | The modal opens and the post is removed from the list | [ ] Pass [ ] Fail |
| Make the browser window narrow | The navbar collapses and tables scroll sideways | [ ] Pass [ ] Fail |

## 5. Screenshots to Take
1. Homepage
2. Lesson (post details) page
3. phpMyAdmin: categories table with data
4. phpMyAdmin: posts table with data
5. phpMyAdmin Designer: relationship between the two tables
6. Admin dashboard
7. Categories page
8. Add post form
9. Edit post page
10. Posts list with the delete confirmation modal open
