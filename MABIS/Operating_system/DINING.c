#include <stdio.h>
#include <stdlib.h>
#include <pthread.h>
#include <semaphore.h>
#include <unistd.h>
#define N 5

sem_t chopstick[N];
sem_t room;

void *philosopher(void *arg)
{
    int id = *(int *)arg;
    printf("philosopher %d is thinking \n", id + 1);

    sleep(1);
    sem_wait(&room);
    sem_wait(&chopstick[id]);
    printf("philosopher %d picked up left chopstick \n", id + 1);
    sem_wait(&chopstick[(id + 1) % N]);
    printf("philosopher %d picked up right chopstick \n", id + 1);
    printf("philosopher %d is eating.\n", id + 1);
    sleep(2);
    sem_post(&chopstick[(id + 1) % N]);
    printf("philosopher %d put down right chopstick.\n", id + 1);
    sem_post(&chopstick[id]);
    printf("philosopher %d put down left chopstick.\n", id + 1);
    sem_post(&room);

    printf("philosopher %d finished eating & is thinking again \n", id + 1);
    return NULL;
}

int main()
{
    pthread_t philosopher_thread[N];
    int id[N], i;

    for (i = 0; i < N; i++) {
        sem_init(&chopstick[i], 0, 1);
    }
    sem_init(&room, 0, N - 1);

    for (i = 0; i < N; i++) {
        id[i] = i;
        if (pthread_create(&philosopher_thread[i], NULL, philosopher, &id[i]) != 0) {
            printf("Error creating philosopher thread.\n");
            exit(1);
        }
    }

    for (i = 0; i < N; i++) {
        pthread_join(philosopher_thread[i], NULL);
    }

    for (i = 0; i < N; i++) {
        sem_destroy(&chopstick[i]);
    }
    sem_destroy(&room);

    printf("\nAll philosophers have finished their activities.\n");
    return 0;
}

