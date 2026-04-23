<?php

class ContentManagement {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /**
     * Get all active content
     */
    public function getAllContent() {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_content
                WHERE status = 'active'
                ORDER BY created_at DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching content: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all content (including inactive)
     */
    public function getAllContentWithInactive() {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_content
                ORDER BY created_at DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching all content: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get content by ID
     */
    public function getContentById($content_id) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_content
                WHERE content_id = :content_id
            ");
            $stmt->bindValue(':content_id', $content_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching content by ID: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create new content
     */
    public function createContent($contentData) {
        $requiredFields = ['topic', 'content_text', 'author'];

        foreach ($requiredFields as $field) {
            if (empty($contentData[$field])) {
                throw new Exception("Missing required field: {$field}");
            }
        }

        try {
            $query = "INSERT INTO system_admin_content
                      (topic, content_image, content_text, author, status)
                      VALUES
                      (:topic, :content_image, :content_text, :author, :status)";

            $stmt = $this->db->prepare($query);

            $stmt->bindValue(':topic', $contentData['topic'], PDO::PARAM_STR);
            $stmt->bindValue(':content_image', $contentData['content_image'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':content_text', $contentData['content_text'], PDO::PARAM_STR);
            $stmt->bindValue(':author', $contentData['author'], PDO::PARAM_STR);
            $stmt->bindValue(':status', 'active', PDO::PARAM_STR);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log('Content Insert PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Content Insert Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update existing content
     */
    public function updateContent($content_id, $contentData) {
        try {
            $query = "UPDATE system_admin_content SET
                        topic = :topic,
                        content_image = :content_image,
                        content_text = :content_text,
                        author = :author,
                        updated_at = NOW()
                      WHERE content_id = :content_id";

            $stmt = $this->db->prepare($query);

            $stmt->bindValue(':topic', $contentData['topic'], PDO::PARAM_STR);
            $stmt->bindValue(':content_image', $contentData['content_image'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':content_text', $contentData['content_text'], PDO::PARAM_STR);
            $stmt->bindValue(':author', $contentData['author'], PDO::PARAM_STR);
            $stmt->bindValue(':content_id', $content_id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log('Content Update PDO Exception: ' . $e->getMessage());
            throw new Exception("Database error: " . $e->getMessage());
        } catch (Exception $e) {
            error_log('Content Update Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete content (soft delete)
     */
    public function deleteContent($content_id) {
        try {
            $stmt = $this->db->prepare("
                UPDATE system_admin_content
                SET status = 'inactive', updated_at = NOW()
                WHERE content_id = :content_id
            ");
            $stmt->bindValue(':content_id', $content_id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error deleting content: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Permanently delete content
     */
    public function hardDelete($content_id) {
        try {
            $stmt = $this->db->prepare("
                DELETE FROM system_admin_content
                WHERE content_id = :content_id
            ");
            $stmt->bindValue(':content_id', $content_id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error hard deleting content: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get latest content (for display)
     */
    public function getLatestContent($limit = 6) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM system_admin_content
                WHERE status = 'active'
                ORDER BY created_at DESC
                LIMIT :limit
            ");
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching latest content: " . $e->getMessage());
            return [];
        }
    }
}
