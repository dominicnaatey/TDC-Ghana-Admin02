import { Head } from '@inertiajs/react';
import MainLayout from '@/Layouts/MainLayout';
import BoardHero from '@/components/board/BoardHero';
import BoardMembers from '@/components/board/BoardMembers';

interface BoardMember {
  id: number;
  name: string;
  position: string;
  bio: string;
  image: string;
  qualifications?: string[];
}

interface Props {
    members: BoardMember[];
}

export default function BoardMembersPage({ members }: Props) {
    return (
        <MainLayout>
            <Head title="Board of Directors | TDC Ghana Ltd" />
            <BoardHero />
            <BoardMembers members={members} />
        </MainLayout>
    );
}
