# Database entity relationship diagram

The permission tables and their pivots are created by Spatie Laravel Permission's published migration. Choir members are records and do not use the administrator `users` table.

```mermaid
erDiagram
    USERS ||--o{ MEMBERSHIP_APPLICATION_DECISIONS : decides
    USERS ||--o{ INTERVIEW_ASSESSMENTS : interviews
    USERS ||--o{ ANNOUNCEMENTS : authors
    USERS ||--o{ AUDIT_LOGS : performs

    MEMBERSHIP_APPLICATIONS ||--o{ INTERVIEW_ASSESSMENTS : has
    MEMBERSHIP_APPLICATIONS ||--o{ MEMBERSHIP_APPLICATION_DECISIONS : records
    MEMBERSHIP_APPLICATIONS ||--o| MEMBERS : creates
    INTERVIEW_ASSESSMENTS o|--o{ INTERVIEW_ASSESSMENTS : reschedules

    ALBUMS o|--o{ SONGS : contains
    EVENTS o|--o{ GALLERIES : groups
    GALLERIES ||--o{ GALLERY_IMAGES : contains

    USERS {
        bigint id PK
        string name
        string email UK
        boolean is_active
    }
    MEMBERSHIP_APPLICATIONS {
        bigint id PK
        string application_number UK
        string email
        string voice_section
        string status
    }
    INTERVIEW_ASSESSMENTS {
        bigint id PK
        bigint membership_application_id FK
        bigint interviewer_id FK
        bigint rescheduled_from_id FK
        datetime scheduled_at
        string outcome
    }
    MEMBERSHIP_APPLICATION_DECISIONS {
        bigint id PK
        bigint membership_application_id FK
        bigint decided_by FK
        string decision
        datetime decided_at
    }
    MEMBERS {
        bigint id PK
        bigint membership_application_id FK_UK
        string member_number UK
        string voice_section
        string status
    }
    ALBUMS {
        bigint id PK
        string slug UK
        string title
    }
    SONGS {
        bigint id PK
        bigint album_id FK
        string slug
        string audio_path
    }
    VIDEOS {
        bigint id PK
        string slug UK
        string source
        string youtube_video_id
        string video_path
    }
    EVENTS {
        bigint id PK
        string slug UK
        datetime starts_at
    }
    ANNOUNCEMENTS {
        bigint id PK
        bigint author_id FK
        string slug UK
        datetime published_at
    }
    GALLERIES {
        bigint id PK
        bigint event_id FK
        string slug UK
    }
    GALLERY_IMAGES {
        bigint id PK
        bigint gallery_id FK
        string image_path
    }
    CONTACT_MESSAGES {
        bigint id PK
        string email
        datetime read_at
    }
    SETTINGS {
        bigint id PK
        string key UK
        text value
    }
    AUDIT_LOGS {
        bigint id PK
        bigint actor_id FK
        string action
        string auditable_type
        bigint auditable_id
    }
```

Application decision rows and interview records are retained. A rescheduled interview is a new row pointing to the prior interview. `members.membership_application_id` is unique so an application can create at most one member. The approval service must still enforce that the latest interview assessment passed; this cross-row rule belongs in the transactional membership workflow.
