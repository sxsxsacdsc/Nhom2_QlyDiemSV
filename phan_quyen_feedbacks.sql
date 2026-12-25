-- Chạy bằng sa, sau khi đã php artisan migrate
USE student_management;
GO
GRANT SELECT, UPDATE ON dbo.feedbacks TO role_admin;
DENY SELECT, INSERT, UPDATE, DELETE ON dbo.feedbacks TO role_student;
-- role_webapp đã có quyền qua db_datareader, db_datawriter
GO
