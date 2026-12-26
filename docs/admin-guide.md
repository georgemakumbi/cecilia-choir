# Administrator guide

## Sign in

Open `/admin/login` and use the administrator account created by the system operator. There is no public account registration. Contact the system operator if your account is inactive or you need a role changed. Sign out when you finish using a shared device.

The dashboard shows the records and actions available to your role. Navigation links are permission filtered, and the server checks permissions on every protected request.

## Membership applications

1. Open **Applications** and search by applicant name, email, or application number. Filter by status to narrow the list.
2. Open an application and move it to **Under review** or **Shortlisted**.
3. Schedule an interview for a shortlisted applicant. Reschedule from the current scheduled interview so the previous appointment is preserved in the history.
4. After the interview, record the outcome, assessment notes, and recommendation.
5. A Choir Administrator or Super Administrator can approve or reject the application. Approval is enabled only after the latest interview is completed with a passed outcome. Approval creates one active member record and member number.
6. Application and interview actions are recorded in the audit log. Email updates are sent when mail is configured.

## Members

Use **Members** to search, filter, and open member profiles. Member records are created by application approval and do not have login accounts. Member data exports are available to administrators with the report export permission.

## Website content

Use the relevant section in the administration navigation:

- **Music** manages albums and songs. Add an album first when songs should be grouped under it. Audio and artwork are uploaded to Laravel's public storage disk.
- **Videos** accepts a recognized YouTube URL or an uploaded MP4, MOV, or WebM file. YouTube videos use a privacy-enhanced embed. Uploaded files are limited by application validation and server upload limits.
- **Events** stores the venue and dates and can include a poster. Publish an event to show it on the public site.
- **News** manages announcements and optional images.
- **Gallery** manages gallery details and event association. Upload up to 20 images at a time, then edit each caption, alt text, and display order.

The public website displays published records only. Save a record with its publication checkbox clear to keep it as a draft. Deleting a record soft-deletes the database record; uploaded media cleanup should be handled through the storage process.

## Reports and audit history

**Reports** summarizes application statuses and monthly application volume, active members by voice section, member status, completed interview outcomes, and published content. Authorized administrators can download member and application CSV files. These files contain personal information and should be stored and shared only through approved channels.

**Audit log** is available to users with the audit permission. It records membership workflow decisions, content changes, contact submissions, and administrator sign-in activity, including request time and available IP/user-agent data. Public contact and application message bodies are not copied into audit entries.

## Email

Membership and contact emails use the application's Laravel mail configuration. If a notification is missing, ask the system operator to check SMTP settings and Laravel logs. Local development defaults to the log mailer, which writes messages to the application log instead of sending them.
