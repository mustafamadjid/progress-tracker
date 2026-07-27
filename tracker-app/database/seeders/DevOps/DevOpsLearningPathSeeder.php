<?php

namespace Database\Seeders\DevOps;

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DevOpsLearningPathSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $path = LearningPath::query()->firstOrCreate(
                ['slug' => 'devops-engineering'],
                [
                    'title' => 'DevOps Engineering',
                    'description' => 'Learning path dari fundamental hingga advanced DevOps.',
                    'difficulty' => 'mixed',
                    'estimated_minutes' => 9000,
                    'status' => LearningPathStatus::Published->value,
                    'version' => 1,
                    'published_at' => now(),
                ]
            );

            foreach ($this->roadmap() as $levelPosition => $definition) {
                $level = Level::query()->firstOrCreate(
                    ['learning_path_id' => $path->id, 'slug' => $definition['slug']],
                    [
                        'title' => $definition['title'],
                        'description' => $definition['description'],
                        'objectives' => $definition['topics'],
                        'position' => $levelPosition + 1,
                        'estimated_minutes' => $definition['estimated_minutes'],
                    ]
                );

                foreach ($definition['topics'] as $itemPosition => $topic) {
                    RoadmapItem::query()->firstOrCreate(
                        ['level_id' => $level->id, 'slug' => Str::slug($topic)],
                        [
                            'title' => $topic,
                            'item_type' => 'lesson',
                            'content' => ['topics' => [$topic]],
                            'position' => $itemPosition + 1,
                            'estimated_minutes' => 20,
                            'weight' => 1,
                            'is_required' => true,
                        ]
                    );
                }

                RoadmapItem::query()->firstOrCreate(
                    ['level_id' => $level->id, 'slug' => Str::slug($definition['project'])],
                    [
                        'title' => $definition['project'],
                        'item_type' => 'project',
                        'description' => $definition['project_description'],
                        'position' => count($definition['topics']) + 1,
                        'estimated_minutes' => 120,
                        'weight' => 2,
                        'is_required' => true,
                    ]
                );
            }
        });
    }

    private function roadmap(): array
    {
        return [
            [
                'slug' => 'computer-internet-fundamentals', 'title' => 'Computer and Internet Fundamentals', 'description' => 'Dasar komputer dan internet.', 'estimated_minutes' => 240,
                'topics' => ['Cara Kerja CPU, RAM, dan Storage', 'Process dan Thread', 'Filesystem', 'Client-Server', 'HTTP dan HTTPS', 'DNS', 'TCP/IP', 'TLS', 'Reverse Proxy', 'Load Balancer'],
                'project' => 'Dokumentasikan Proses Browser ke Response', 'project_description' => 'Dokumentasikan proses ketika pengguna membuka website hingga menerima response.',
            ],
            [
                'slug' => 'linux-fundamentals', 'title' => 'Linux Fundamentals', 'description' => 'Fondasi Linux untuk DevOps.', 'estimated_minutes' => 360,
                'topics' => ['Linux Filesystem', 'File dan Directory Command', 'User dan Group', 'Permission', 'Process Management', 'Package Management', 'Service Management', 'Log dengan journalctl', 'Disk dan Mount', 'Networking Command', 'SSH', 'Cron', 'Bash Scripting Dasar'],
                'project' => 'Setup Ubuntu Server', 'project_description' => 'Install Ubuntu Server tanpa GUI, user non-root, SSH key, Nginx, dan aplikasi sederhana.',
            ],
            [
                'slug' => 'git-collaboration', 'title' => 'Git and Collaboration', 'description' => 'Version control dan kolaborasi.', 'estimated_minutes' => 180,
                'topics' => ['Repository', 'Commit', 'Branch', 'Merge', 'Rebase', 'Tag', 'Release', 'GitHub Flow', 'Conventional Commits', 'Semantic Versioning'],
                'project' => 'Mengelola Repository Aplikasi', 'project_description' => 'Gunakan branching strategy, pull request, tag, dan release.',
            ],
            [
                'slug' => 'networking-for-devops', 'title' => 'Networking for DevOps', 'description' => 'Jaringan komputer untuk DevOps.', 'estimated_minutes' => 300,
                'topics' => ['OSI dan TCP/IP Model', 'TCP dan UDP', 'DNS', 'DHCP', 'CIDR dan Subnetting', 'NAT', 'Firewall', 'Port dan Socket', 'Routing', 'Reverse Proxy', 'TLS', 'Load Balancing'],
                'project' => 'Topologi Laptop VM Nginx Application PostgreSQL', 'project_description' => 'Buat topologi dan aktifkan HTTPS.',
            ],
            [
                'slug' => 'containers-docker', 'title' => 'Containers with Docker', 'description' => 'Containerization dengan Docker.', 'estimated_minutes' => 240,
                'topics' => ['Image dan Container', 'Layer', 'Dockerfile', 'Volume', 'Bind Mount', 'Docker Network', 'Docker Compose', 'Multi-stage Build', 'Healthcheck', 'Registry', 'Container Security Dasar'],
                'project' => 'Docker Compose Multi-Service', 'project_description' => 'Jalankan frontend, backend, Redis, dan PostgreSQL dengan Docker Compose.',
            ],
            [
                'slug' => 'cicd', 'title' => 'CI/CD', 'description' => 'Continuous Integration dan Delivery.', 'estimated_minutes' => 240,
                'topics' => ['Pipeline', 'Runner', 'Job dan Stage', 'Artifact', 'Cache', 'Secrets', 'Linting', 'Testing', 'Build', 'Deployment', 'Rollback'],
                'project' => 'GitHub Actions Pipeline', 'project_description' => 'Lint, test, build image, push image, deploy ke VPS.',
            ],
            [
                'slug' => 'cloud-fundamentals', 'title' => 'Cloud Fundamentals', 'description' => 'Dasar cloud computing.', 'estimated_minutes' => 240,
                'topics' => ['Virtual Machine', 'Object dan Block Storage', 'IAM', 'VPC', 'Security Group', 'Load Balancer', 'DNS', 'Auto Scaling', 'Monitoring', 'Shared Responsibility Model'],
                'project' => 'Deploy ke Cloud', 'project_description' => 'Deploy aplikasi containerized pada free tier atau lokal ekuivalen.',
            ],
            [
                'slug' => 'kubernetes', 'title' => 'Kubernetes', 'description' => 'Orchestration container.', 'estimated_minutes' => 360,
                'topics' => ['Pod', 'ReplicaSet', 'Deployment', 'Service', 'Ingress', 'Namespace', 'ConfigMap', 'Secret', 'PersistentVolume', 'PersistentVolumeClaim', 'StatefulSet', 'DaemonSet', 'Job', 'CronJob', 'Helm'],
                'project' => 'Deploy Multi-Service ke Kubernetes', 'project_description' => 'Deploy ke Minikube, Kind, atau K3s.',
            ],
            [
                'slug' => 'infrastructure-as-code', 'title' => 'Infrastructure as Code', 'description' => 'Infrastructure as code dengan Terraform.', 'estimated_minutes' => 240,
                'topics' => ['Terraform Provider', 'Resource', 'Data Source', 'Variable', 'Output', 'Module', 'State', 'Remote State', 'Lifecycle', 'Plan dan Apply Workflow'],
                'project' => 'Provision VM dengan Terraform', 'project_description' => 'Provision VM, network, firewall, dan output IP.',
            ],
            [
                'slug' => 'configuration-management', 'title' => 'Configuration Management', 'description' => 'Konfigurasi dengan Ansible.', 'estimated_minutes' => 180,
                'topics' => ['Ansible Inventory', 'Playbook', 'Task', 'Variable', 'Template', 'Handler', 'Role', 'Idempotency'],
                'project' => 'Playbook Setup Server', 'project_description' => 'Buat playbook menyiapkan server deployment.',
            ],
            [
                'slug' => 'observability', 'title' => 'Observability', 'description' => 'Monitoring, log, dan trace.', 'estimated_minutes' => 240,
                'topics' => ['Metrics', 'Logs', 'Traces', 'Prometheus', 'Grafana', 'Loki', 'Alertmanager', 'OpenTelemetry', 'Service Level Indicator', 'Service Level Objective'],
                'project' => 'Dashboard Observability', 'project_description' => 'Dashboard CPU, RAM, disk, rate, latency, dan error.',
            ],
            [
                'slug' => 'gitops', 'title' => 'GitOps', 'description' => 'Operasi berbasis Git.', 'estimated_minutes' => 180,
                'topics' => ['Declarative Deployment', 'Desired State', 'Reconciliation', 'Argo CD atau Flux', 'Environment Promotion', 'Drift Detection'],
                'project' => 'GitOps Deployment', 'project_description' => 'Deployment Kubernetes otomatis dari perubahan Git.',
            ],
            [
                'slug' => 'devsecops', 'title' => 'DevSecOps', 'description' => 'Keamanan pipeline DevOps.', 'estimated_minutes' => 240,
                'topics' => ['SSH Hardening', 'Secret Management', 'Dependency Scanning', 'SAST', 'DAST', 'Container Image Scanning', 'Trivy', 'RBAC', 'Kubernetes NetworkPolicy', 'Least Privilege'],
                'project' => 'Security Scan Pipeline', 'project_description' => 'Gagalkan build bila vulnerability kritis ditemukan.',
            ],
            [
                'slug' => 'advanced-devops', 'title' => 'Advanced DevOps', 'description' => 'Topik DevOps tingkat lanjut.', 'estimated_minutes' => 240,
                'topics' => ['High Availability', 'Blue-Green Deployment', 'Canary Deployment', 'Zero-Downtime Deployment', 'Disaster Recovery', 'Backup dan Restore', 'Chaos Engineering', 'Service Mesh', 'Multi-Cluster', 'Platform Engineering', 'FinOps'],
                'project' => 'Mini Production Environment', 'project_description' => 'CI/CD, Kubernetes, IaC, observability, security scanning, backup, recovery.',
            ],
        ];
    }
}