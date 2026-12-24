---
code: M05-L05
slug: m05-l05-cloud-ve-konteyner
title: "Cloud və konteyner"
track_slug: core-foundations
track_title: "Baza Təlim Yolu (Core Foundations)"
track_position: 1
module_code: M05
module_slug: security-foundations
module_title: "Təhlükəsizlik əsasları"
module_position: 6
phase: 2
difficulty: 2
est_minutes: 60
version: 1
status: published
prerequisites:
  - M05-L04
---

<!-- section:intro -->
## Bu nədir və niyə lazımdır?

Müasir sistemlər buludda (AWS/GCP/Azure) və **Docker / Kubernetes** konteynerlərində işləyir. Bulud və konteynerdə ən böyük fəlakətlər "zero-day"lərdən deyil, **yanlış konfiqurasiyalardan** baş verir: açıq S3 obyekt saxlama bucket-ləri, həddindən artıq geniş IAM icazələri (`*`), SSRF ilə `169.254.169.254` **metadata** sızması, köhnə zəif Docker image-ləri və Kubernetes RBAC səhvləri.

### Gündəlik həyatdan bənzətmə (Analogy)

- **Shared Responsibility (Paylaşılan Məsuliyyət):** Bulud provayderi mənzil binasının betonunu, damını və giriş qapısını (Security *of* the Cloud) qoruyur; lakin mənzilin pəncərəsini açıq qoymamaq və seyfə kod qoymaq (Security *in* the Cloud) sizin məsuliyyətinizdir!

### Cloud & Konteyner Təhlükəsizlik Sərhədi Diaqramı

```text
[Bulud Provayderi] : Fiziki Server, Hipervizor, Şəbəkə Aparatı
------------------------------------------------------------------
[Müştəri Məsuliyyəti]: IAM (Least Privilege) | Bucket ACL (Private) | Image Scan | K8s RBAC
```

<!-- section:subtopic-shared -->
## 1. Shared Responsibility Model (Paylaşılan Məsuliyyət)

IaaS/PaaS/SaaS modellərindən asılı olmayaraq **Verilənlərin (Data), IAM-in və Konfiqurasiyanın** təhlükəsizliyi həmişə müştəriyə aiddir.

<!-- section:subtopic-iam -->
## 2. IAM (Identity and Access Management)

Buludda istifadəçi və servislərə **Policy** (Principal, Action, Resource, Condition) verilir. Əsas qayda: `Action: "*"` və `Resource: "*"` qadağandır — yalnız konkret rol/xidmət üçün **Least Privilege**.

<!-- section:subtopic-storage -->
## 3. Obyekt Saxlama (S3 / MinIO Buckets)

Obyekt saxlama bucket-ləri (`s3://company-backups`) default olaraq **Tam Özəl (Block Public Access)** olmalıdır. İctimai statik fayllar üçün belə bucket əvəzinə CDN + məhdud policy işlədilir.

<!-- section:subtopic-metadata -->
## 4. Instance Metadata Service (`169.254.169.254`)

Bulud VM-ləri öz IAM müvəqqəti açarlarını link-local `http://169.254.169.254/latest/meta-data/` ünvanından alır. Əgər tətbiqdə **SSRF** zəifliyi varsa, hücumçu **IMDSv1** üzərindən birbaşa IAM tokenlərini oxuya bilər! **Həll:** Yalnız **IMDSv2** (PUT ilə session token tələb edir + hop limit = 1) istifadə etmək.

<!-- section:subtopic-scan -->
## 5. Konteyner Image Skanı (Trivy / Grype)

Docker image-lərdə köhnə OS paketləri (CVE) və ya Dockerfile içində `ENV SECRET=...` sirləri ola bilər. Build zamanı `trivy image` / SBOM skanı aparılmalı, `USER nonroot` və minimal base image (`alpine` / `distroless`) seçilməlidir.

<!-- section:subtopic-namespaces -->
## 6. Linux Namespaces və Cgroups (Konteyner İzolyasiyası)

Docker konteynerləri **`namespaces`** (`pid`, `net`, `mnt`, `ipc`, `uts`, `user` — görünürlüyü təcrid edir) və **`cgroups`** (CPU, RAM, PID limitləri) üzərində qurulur. `cap_drop: ALL` + `no-new-privileges` + `read-only` rootfs konteyner qaçışını bloklayır.

<!-- section:subtopic-k8s-rbac -->
## 7. Kubernetes RBAC

Kubernetes-də `Role` / `ClusterRole` və `RoleBinding` ilə pod/serviceaccount icazələri verilir. `cluster-admin` rolunu adi podlara bağlamaq və ya `secrets` üzərində `list/watch` vermək bütün klasterin ələ keçirilməsinə gətirib çıxarır.

<!-- section:troubleshooting -->
## Tipik Səhvlər və Nasazlıq Axtarışı (Troubleshooting)

1. **`Read-only file system` konteyner xətası:** `read_only: true` qoyulub, amma tətbiq `/tmp`-yə yazır — `/tmp` və işçi qovluq üçün ayrıca `tmpfs` mount edin.
2. **S3 Bucket `PublicRead` qalıb:** ACL ilə yanaşı Bucket Policy və Account-level `BlockPublicAccess` yoxlanılmalıdır.

<!-- section:security -->
## Hücum Baxışı, Aşkarlama və Müdafiə

- **Hücum baxışı (Red Team):** Açıq S3/MinIO bucket-lərdən backup endirmək, SSRF ilə **IMDSv1** (`169.254.169.254`) tokeni oğurlamaq, `privileged: true` və ya `docker.sock` mount edilmiş konteynerdən hosta çıxmaq.
- **Aşkarlama (Blue Team):** CloudTrail/Audit loglarda `PutBucketAcl` (Public), `CreateAccessKey`, konteyner skanında CRITICAL CVE-lər.
- **Müdafiə (Hardening):** Block Public Access, IMDSv2 məcburi, Least Privilege IAM/K8s RBAC, `cap_drop: ALL`, `no-new-privileges`, `USER nonroot`, imzalı/skan olunmuş image-lər.

<!-- section:lab -->
## Praktiki Lab və CTF Tapşırığı

- **Lab:** `/lab/fixtures/image_sbom.json` və `/lab/fixtures/s3_buckets.json` lokal obyekt saxlama + image skan datasetlərini analiz edərək zəif paketləri (`CRITICAL` CVE) və açıq bucket-ləri siyahılayın.
- **CTF:** İctimai (`public_read: true`) konfiqurasiya edilmiş obyekt saxlama bucket-inin içindəki gizli obyektdən flagı tapıb `/workspace/cloud_report.json` faylına yazın.

<!-- section:summary -->
## Xülasə və Rəsmi Mənbələr

- Buludda məlumat və konfiqurasiya müştərinin məsuliyyətidir (Shared Responsibility).
- IMDSv2, Private Buckets, Least Privilege IAM/RBAC və `cap_drop: ALL` qeyri-root konteynerlər əsas müdafiədir.
- **Rəsmi mənbələr:** CIS Docker & Kubernetes Benchmarks, AWS Shared Responsibility & IMDSv2 Docs, Aqua Trivy Docs.
- **Yoxlanma tarixi:** `2026-12-24`
