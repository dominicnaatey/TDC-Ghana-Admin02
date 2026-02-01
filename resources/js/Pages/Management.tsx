import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import ManagementHero from '@/components/management/ManagementHero';
import ManagementMembers from '@/components/management/ManagementMembers';

interface ManagementMember {
  id: number;
  name: string;
  position: string;
  bio: string;
  image: string;
  qualifications?: string[];
}

interface Props {
    members: ManagementMember[];
}

export default function Management({ members }: Props) {
    return (
        <MainLayout>
            <Head title="Management Team | TDC Ghana Ltd" />
            <ManagementHero />
            <ManagementMembers members={members} />
        </MainLayout>
    );
}
