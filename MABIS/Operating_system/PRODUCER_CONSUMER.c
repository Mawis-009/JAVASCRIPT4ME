// Producer-Consumer Problem
// Using Threads, Mutex and Semaphores

#include <stdio.h>
#include <stdlib.h>
#include <pthread.h>
#include <semaphore.h>
#include <unistd.h>

#define BUFFER_SIZE 5

sem_t empty;
sem_t full;

pthread_mutex_t mutex;

int buffer[BUFFER_SIZE];
int in = 0;
int out = 0;

void *producer(void *pnum) {
    int item;

    while (1) {
        item = rand() % 100;

        sem_wait(&empty);

        pthread_mutex_lock(&mutex);

        buffer[in] = item;

        printf("Producer %d: Insert Item %d at %d\n",
               *((int *)pnum), buffer[in], in);

        in = (in + 1) % BUFFER_SIZE;

        pthread_mutex_unlock(&mutex);

        sem_post(&full);

        sleep(1);
    }

    return NULL;
}

void *consumer(void *cnum) {
    int item;

    while (1) {
        sem_wait(&full);

        pthread_mutex_lock(&mutex);

        item = buffer[out];

        printf("Consumer %d: Remove Item %d from %d\n",
               *((int *)cnum), item, out);

        out = (out + 1) % BUFFER_SIZE;

        pthread_mutex_unlock(&mutex);

        sem_post(&empty);

        sleep(1);
    }

    return NULL;
}

int main() {
    pthread_t producerThread[3];
    pthread_t consumerThread[3];

    int id[3] = {1, 2, 3};
    int i;

    pthread_mutex_init(&mutex, NULL);

    sem_init(&empty, 0, BUFFER_SIZE);
    sem_init(&full, 0, 0);

    for (i = 0; i < 3; i++)
        pthread_create(&producerThread[i], NULL,
                       producer, &id[i]);

    for (i = 0; i < 3; i++)
        pthread_create(&consumerThread[i], NULL,
                       consumer, &id[i]);

    for (i = 0; i < 3; i++)
        pthread_join(producerThread[i], NULL);

    for (i = 0; i < 3; i++)
        pthread_join(consumerThread[i], NULL);

    return 0;
}
