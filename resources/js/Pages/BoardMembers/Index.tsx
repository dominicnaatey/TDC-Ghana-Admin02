import React from 'react';
import { Head } from '@inertiajs/react';
import BoardHero from '@/Components/board/BoardHero';
import BoardMembers from '@/Components/board/BoardMembers';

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

export default function Index({ members }: Props) {
    return (
        <>
            <Head title="Board of Directors | TDC Ghana Ltd" />
            <main className="min-h-screen">
                <BoardHero />
                <BoardMembers members={members} />
            </main>
        </>
    );
}
