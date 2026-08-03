# Production deployment

Pushes to `main` are validated and deployed to the Phlus EC2 instance by
`.github/workflows/deploy-production.yml`. The workflow can also be run manually
from the repository's Actions tab.

## GitHub environment

Create an environment named `production` under **Settings → Environments**.
Add a required reviewer if production deployments should require approval.

Add these environment secrets:

| Secret | Value |
| --- | --- |
| `EC2_SSH_KEY` | Private key for the restricted deployment user |
| `EC2_KNOWN_HOSTS` | Trusted EC2 SSH host-key line from `ssh-keyscan -H HOST` |

Add these non-sensitive environment variables:

| Variable | Value |
| --- | --- |
| `DEPLOY_HOST` | Public hostname or Elastic IP of the EC2 instance |
| `DEPLOY_PORT` | SSH port, normally `22` |
| `DEPLOY_USER` | SSH user, commonly `bitnami`, `ubuntu`, or `ec2-user` |
| `EC2_THEME_PATH` | Absolute theme directory ending in `/wp-content/themes/phlus-theme` |

Example path: `/var/www/html/wp-content/themes/phlus-theme`.

## EC2 preparation

The deployment user must be able to SSH to the instance and write to the theme
directory. The directory must already exist; the workflow intentionally refuses
to create or deploy to an unexpected path.

```sh
sudo mkdir -p /var/www/html/wp-content/themes/phlus-theme
sudo chown -R DEPLOY_USER:WEB_GROUP /var/www/html/wp-content/themes/phlus-theme
```

Add the public half of the deployment key to the user's
`~/.ssh/authorized_keys`. Keep the private key only in the GitHub environment
secret. Generate `EC2_KNOWN_HOSTS` from a trusted network and compare its key
fingerprint with the instance before saving it. Port 22 must be reachable from GitHub-hosted runners, or the workflow
must be changed to use a self-hosted runner within the VPC.

## Deployment behavior

- PHP and JavaScript syntax are checked before deployment.
- Only one production deployment can run at a time.
- `rsync --delete` makes the EC2 theme match the repository exactly.
- Repository metadata and documentation are not copied to WordPress.
- The workflow verifies PHP syntax on EC2 after synchronization, including
  Bitnami's `/opt/bitnami/php/bin/php` location.
