import React from 'react';
import { Head } from '@inertiajs/react';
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

export default function Index({ members }: Props) {
    return (
        <>
            <Head title="Management Team | TDC Ghana Ltd" />
            <main className="min-h-screen">
                <ManagementHero />
                <ManagementMembers members={members} />
            </main>
        </>
    );
}
