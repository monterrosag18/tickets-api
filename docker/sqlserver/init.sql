IF DB_ID('$(DBNAME)') IS NULL
BEGIN
    DECLARE @sql NVARCHAR(MAX);
    SET @sql = N'CREATE DATABASE [' + REPLACE('$(DBNAME)', ']', ']]') + N']';
    EXEC(@sql);
END
GO
